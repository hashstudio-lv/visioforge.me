@extends('errors.page', [
    'code' => '419',
    'previousUrl' => url()->previous(),
    'heading' => __('Your session expired'),
    'description' => __('Go back, refresh the page and try again.'),
])
