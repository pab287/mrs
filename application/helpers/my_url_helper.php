<?php
	if ( ! function_exists('root_url')){
		function root_url($uri = NULL){
			$rootUrl = get_instance()->config->config['root_url'];
			if($uri){ $rootUrl .= $uri; }
			return $rootUrl;
		}
	}
	if ( ! function_exists('login_url')){
		function login_url($uri = NULL){
			$loginUrl = get_instance()->config->config['login_url'];
			if($uri){ $loginUrl .= $uri; }
			return $loginUrl;
		} 
	}
	if ( ! function_exists('portal_url')){
		function portal_url($uri = NULL){
			$portalUrl = get_instance()->config->config['portal_url'];
			if($uri){ $portalUrl .= $uri; }
			return $portalUrl;
		} 
	}
?>