<?php
// First-touch lead source for Gravity Forms. Off by default; turned on per
// site under Dashboard > Brand Settings > Features.
//
// A small inline script saves how the visitor first reached the site
// (referrer, landing page, UTM tags, ad click IDs) in a first-party cookie
// named bb_ft for 90 days, and never overwrites it. When a Gravity Form is
// submitted, PHP reads the cookie, sorts it into a source (Google Organic,
// Google Ads, ...) and fills any field whose "Parameter Name" is one of
// bbcore_lead_source_fields() (bb_first_touch holds all four in one). Sorting happens at submission, so page
// caching doesn't affect it. No names, emails or IP addresses are stored.

if (!defined('ABSPATH')) {
    exit;
}

function bbcore_lead_source_enabled() {
    return (bool) get_option('bbcore_lead_source_enabled', 0);
}

// Gravity Forms parameter name => what goes in it. These names are typed
// into forms on client sites: never rename them.
function bbcore_lead_source_fields() {
    return array(
        'bb_lead_source' => 'source',
        'bb_first_referrer' => 'ref',
        'bb_first_landing' => 'landing',
        'bb_first_campaign' => 'campaign',
        'bb_first_touch' => 'all',
    );
}

function bbcore_lead_source_script() {
    if (!bbcore_lead_source_enabled() || is_admin()) {
        return;
    }
    $js = <<<'JS'
(function(){try{var n='bb_ft';if(/(?:^|;\s*)bb_ft=/.test(document.cookie))return;var q=new URLSearchParams(location.search),r='',s=location.hostname.replace(/^www\./,'');try{if(document.referrer){var u=new URL(document.referrer),h=u.hostname.replace(/^www\./,'');if(h&&h!==s)r=(u.protocol+'//'+u.hostname+u.pathname).slice(0,200);}}catch(e){}var g=function(k){return(q.get(k)||'').slice(0,100);};var d={ref:r,landing:location.pathname.slice(0,200),us:g('utm_source'),um:g('utm_medium'),uc:g('utm_campaign'),gclid:(q.has('gclid')||q.has('gbraid')||q.has('wbraid'))?1:0,fbclid:q.has('fbclid')?1:0};document.cookie=n+'='+encodeURIComponent(JSON.stringify(d))+';path=/;max-age=7776000;SameSite=Lax'+(location.protocol==='https:'?';Secure':'');}catch(e){}})();
JS;
    wp_register_script('bbcore-lead-source', false, array(), BBCORE_VERSION, true);
    wp_enqueue_script('bbcore-lead-source');
    wp_add_inline_script('bbcore-lead-source', $js);
}
add_action('wp_enqueue_scripts', 'bbcore_lead_source_script');

function bbcore_lead_source_fill_fields($form) {
    if (!bbcore_lead_source_enabled() || empty($form['fields'])) {
        return;
    }
    $map = bbcore_lead_source_fields();
    $data = null;
    foreach ($form['fields'] as $field) {
        $name = isset($field->inputName) ? (string) $field->inputName : '';
        if (!isset($map[$name])) {
            continue;
        }
        if ($data === null) {
            $data = bbcore_lead_source_cookie();
        }
        $_POST['input_' . $field->id] = bbcore_lead_source_value($map[$name], $data);
    }
}
add_action('gform_pre_submission', 'bbcore_lead_source_fill_fields');

// The saved first visit, or false if there is no cookie (JavaScript or
// cookies blocked, or a bot).
function bbcore_lead_source_cookie() {
    if (empty($_COOKIE['bb_ft']) || !is_string($_COOKIE['bb_ft'])) {
        return false;
    }
    $data = json_decode(wp_unslash($_COOKIE['bb_ft']), true);
    if (!is_array($data)) {
        return false;
    }
    $clean = array();
    foreach (array('ref', 'landing', 'us', 'um', 'uc') as $key) {
        $clean[$key] = isset($data[$key]) && is_scalar($data[$key]) ? (string) $data[$key] : '';
    }
    $clean['gclid'] = !empty($data['gclid']);
    $clean['fbclid'] = !empty($data['fbclid']);
    return $clean;
}

function bbcore_lead_source_value($key, $d) {
    if ($d === false) {
        return ($key === 'source' || $key === 'all') ? 'Unknown' : '';
    }
    switch ($key) {
        case 'all':
            // e.g. "Google Organic | Referrer: https://www.google.com/ | Landing: /services | Campaign: google / cpc / spring"
            $parts = array(bbcore_lead_source_classify($d));
            $labels = array('ref' => 'Referrer', 'landing' => 'Landing', 'campaign' => 'Campaign');
            foreach ($labels as $part => $label) {
                $value = bbcore_lead_source_value($part, $d);
                if ($value !== '') {
                    $parts[] = $label . ': ' . $value;
                }
            }
            return implode(' | ', $parts);
        case 'source':
            return bbcore_lead_source_classify($d);
        case 'ref':
            return substr(esc_url_raw($d['ref']), 0, 255);
        case 'landing':
            return substr(sanitize_text_field($d['landing']), 0, 255);
        case 'campaign':
            $parts = array_filter(array(
                sanitize_text_field($d['us']),
                sanitize_text_field($d['um']),
                sanitize_text_field($d['uc']),
            ), 'strlen');
            return substr(implode(' / ', $parts), 0, 255);
    }
    return '';
}

// First match wins.
function bbcore_lead_source_classify($d) {
    $host = strtolower((string) wp_parse_url($d['ref'], PHP_URL_HOST));
    $us = strtolower($d['us']);
    $um = strtolower($d['um']);
    $paid = in_array($um, array('cpc', 'ppc', 'paid', 'paidsearch', 'paid_search'), true);

    if ($d['gclid'] || ($paid && $us === 'google')) {
        return 'Google Ads';
    }
    if ($d['fbclid']
        || in_array($us, array('facebook', 'fb', 'instagram', 'ig'), true)
        || preg_match('/(^|\.)(facebook\.com|fb\.com|instagram\.com)$/', $host)) {
        return 'Facebook/Instagram';
    }
    // ChatGPT and others often send no referrer but add utm_source.
    if ($host === 'gemini.google.com'
        || preg_match('/(^|\.)(chatgpt\.com|openai\.com|perplexity\.ai|claude\.ai|copilot\.microsoft\.com)$/', $host)
        || preg_match('/^(chatgpt(\.com)?|openai|perplexity(\.ai)?|claude(\.ai)?|copilot|gemini)$/', $us)) {
        return 'AI Assistant';
    }
    if ((preg_match('/(^|\.)google\.(com|[a-z]{2}|co\.[a-z]{2}|com\.[a-z]{2})$/', $host) && strpos($host, 'mail.') !== 0)
        || strpos($host, 'googlequicksearchbox') !== false) {
        return 'Google Organic';
    }
    if (preg_match('/(^|\.)(bing\.com|yahoo\.com|duckduckgo\.com|ecosia\.org)$/', $host)) {
        return 'Other Search';
    }
    if ($host !== '' || $us !== '') {
        return 'Other Website';
    }
    return 'Direct';
}
