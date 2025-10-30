<?php
if (!function_exists('e')) {
  function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
if (!function_exists('url')) {
  function url($path=''){
    global $config;
    $base = isset($config['app']['base_url']) ? rtrim($config['app']['base_url'],'/') : '';
    $path = ltrim($path,'/');
    return $base ? ($base.'/'.$path) : '/'.$path;
  }
}
