<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menuku
{
    function __construct()
    {

    }
	
    function top()
    {
				$menu  = '<ul class="nav">';			
	          	$menu .= "<li>";
	          	$menu .= anchor("a/a","A");
          		$menu .= "</li>";
          		$menu .= "<li>";     
          		$menu .= anchor("b/b","B");       
	          	$menu .= "</li>";    
	          	$menu .= "</ul>";
		return 	$menu;
    }
	


	
}