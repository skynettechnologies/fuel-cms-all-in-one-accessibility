<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Fuel_allinoneaccessibility extends Fuel_advanced_module {

    protected $_settings_file;
    protected $_config = [];

    public function __construct($params = array())
    {
        parent::__construct($params);

        // path to persisted admin settings
        $this->_settings_file = ALLINONEACCESSIBILITY_PATH . 'config/settings.json';

        // load defaults from module config directly
        $this->_config = $this->CI->config->item('allinoneaccessibility');
    }

    /**
     * Returns merged settings (defaults + persisted)
     */
    public function get_settings()
    {
        $settings = isset($this->_config) ? $this->_config : array();

        if (file_exists($this->_settings_file))
        {
            $json = file_get_contents($this->_settings_file);
            $saved = json_decode($json, TRUE);
            if (is_array($saved))
            {
                $settings = array_replace_recursive($settings, $saved);
            }
        }
        return $settings;
    }

    /**
     * Saves settings (array) — returns boolean
     */
    public function save_settings($data = array())
    {
        // sanitize keys you expect; do not blindly save $_POST if you want stricter control
        $allowed = array('license_key','colorcode','position','aioa_icon_type','widget_size','custom_position');
        $out = array();
        foreach ($allowed as $k)
        {
            if (isset($data[$k]))
            {
                $out[$k] = $data[$k];
            }
        }
        // if custom_position parts are posted as name="custom_position[x]" they will be nested already

        $json = json_encode($out, JSON_PRETTY_PRINT);
        $ok = (bool) @file_put_contents($this->_settings_file, $json);

        return $ok;
    }

    /**
     * Call external API using curl (simple wrapper)
     * $endpoint - relative endpoint, e.g. '/us/api/widget-settings'
     * $params   - array of data
     */
    public function call_api($endpoint, $params = array(), $method = 'POST')
    {
        $base = $this->config('api_base') ?: 'https://www.skynettechnologies.com';
        $url = rtrim($base, '/') . '/' . ltrim($endpoint, '/');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
        }
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_TIMEOUT, (int)$this->config('curl_timeout', 10));
        $response = curl_exec($ch);
        $errno = curl_errno($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($errno) {
            return array('error' => $err, 'success' => FALSE);
        }

        $decoded = json_decode($response, TRUE);
        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : array('raw' => $response);
    }

    /**
     * Wrapper around module config values.
     * Must remain PUBLIC (matches Fuel_advanced_module)
     */
    public function config($key = NULL, $default = NULL)
    {
        $cfg = $this->_config;
        if ($key === NULL) return $cfg;
        return isset($cfg[$key]) ? $cfg[$key] : $default;
    }

}
