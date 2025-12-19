<?php
session_start();
require_once 'core/Router.php';
require_once 'core/Controller.php';
require_once 'models/Student.php';
require_once 'models/Major.php';
require_once 'config/config.php';


$url = isset($_GET['url']) ? explode('/', rtrim($_GET['url'], '/')) : ['home'];
Router::route($url);