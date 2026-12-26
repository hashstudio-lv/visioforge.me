@extends('errors.page', [
    'code' => '403',
    'heading' => __('Access is limited'),
    'description' => __('You don’t have permission to open this page. If you think you should have access, please contact us.'),
])
