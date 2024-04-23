<?php
$url = 'https://www.php.cn/faq/448222.html';

// Initialize cURL
$ch = curl_init();

// Set URL and other options
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$html = curl_exec($ch);

// Close cURL
curl_close($ch);

// Parse the HTML
$dom = new DOMDocument();

// 禁用标准的 libxml 错误，并启用用户错误处理
$libxml_previous_state = libxml_use_internal_errors(true);
$dom->loadHTML($html);
// 清空 libxml 错误缓冲
libxml_clear_errors();
// 还原之前设置
libxml_use_internal_errors($libxml_previous_state);

// Extract data from the HTML
$title = $dom->getElementsByTagName('title')->item(0)->nodeValue;
$body = $dom->getElementsByTagName('body')->item(0)->nodeValue;

// Print the extracted data
echo "Title: $title\n";
echo "Body: $body\n";