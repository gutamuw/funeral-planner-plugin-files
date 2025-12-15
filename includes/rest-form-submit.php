<?php
add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/send-form/', array(
        'methods' => 'POST',
        'callback' => 'handle_form_submission',
        'permission_callback' => '__return_true',
    ));
});

function handle_form_submission($request)
{
    $data = $request->get_json_params();

    $to = 'luddeelv@hotmail.com';
    $subject = 'Din planerade begravning';
    $message = print_r($data, true);

    $headers = array('Content-Type: text/html; charset=UTF-8');

    // Email skickas bara om STMP är korrekt konfigurerat i WordPress
    // TODO: Vi bör skicka hela PDF-filen, inte obehandlad data
    $sent = wp_mail($to, $subject, nl2br($message), $headers);
    error_log('Mail sent:' . var_export($sent, true));

    return new WP_REST_Response(['success' => true], 200);
}
