<?php
// 네이버 SMTP 설정
$smtp_host = 'smtp.naver.com';
$smtp_port = 587;
$smtp_username = getenv('SMTP_USERNAME');
$smtp_password = getenv('SMTP_PASSWORD');
$smtp_from_email = getenv('SMTP_USERNAME');
$smtp_from_name = 'CNU Airline';
