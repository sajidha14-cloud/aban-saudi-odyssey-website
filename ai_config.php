<?php
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');
define('GEMINI_MODEL', 'gemini-3.8-flash'); // or 'gemini-4-hydrogen'
define('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/openai/chat/completions');
