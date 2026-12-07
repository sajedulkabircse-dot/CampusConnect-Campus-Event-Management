<?php
require_once '../includes/functions.php'; unset($_SESSION['admin_id'],$_SESSION['admin_name']); session_regenerate_id(true); flash('success','You have been signed out.'); redirect('../index.php');
