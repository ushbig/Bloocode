<?php

return [

    /*
    |--------------------------------------------------------------------------
    | App Default Response Messages
    |--------------------------------------------------------------------------
    |
    | These are the api specific codes. They will help to properly differentiate
    | between various responses and errors especially in  case of a single endpoint
    | with multiple 400 errors for example
    |
    */

    'api' => [
        'success' => [
            'code' => 20000,
            'status' => 'ok',
            'successful' => true,
            'message' => 'Request was successful.',
        ],
        'created' => [
            'code' => 20100,
            'status' => 'created',
            'successful' => true,
            'message' => 'Resource was successfully created.',
        ],
        'accepted' => [
            'code' => 20200,
            'status' => 'accepted',
            'successful' => true,
            'message' => 'Resource has been received but not yet acted upon.',
        ],
        'no_content' => [
            'code' => 20400,
            'status' => 'no content',
            'successful' => true,
            'message' => 'Resource has been successfully removed.',
        ],
        'bad_request' => [
            'code' => 40000,
            'status' => 'bad request',
            'successful' => false,
            'message' => 'Bad Request.',
        ],
        'invalid_link' => [
            'code' => 40001,
            'status' => 'invalid link',
            'successful' => false,
            'message' => 'Bad Request. Invalid link detected',
        ],
        'expired_link' => [
            'code' => 40002,
            'status' => 'expired link',
            'successful' => false,
            'message' => 'Bad Request. Expired link detected',
        ],
        'invalid_token' => [
            'code' => 40003,
            'status' => 'invalid token',
            'successful' => false,
            'message' => 'Bad Request. Invalid token detected',
        ],
        'expired_token' => [
            'code' => 40004,
            'status' => 'expired token',
            'successful' => false,
            'message' => 'Bad Request. Expired token detected',
        ],
        'unverified' => [
            'code' => 40005,
            'status' => 'unverified',
            'successful' => false,
            'message' => 'Your email has not been verified',
        ],
        'already_verified' => [
            'code' => 40006,
            'status' => 'already verified',
            'successful' => false,
            'message' => 'Bad Request. User account is already verified',
        ],
        'unauthorised' => [
            'code' => 40100,
            'status' => 'unauthorised',
            'successful' => false,
            'message' => 'Unauthorised Request.',
        ],
        'invalid_credentials' => [
            'code' => 40101,
            'status' => 'invalid credentials',
            'successful' => false,
            'message' => 'Your username or password is incorrect',
        ],
        'forbidden' => [
            'code' => 40300,
            'status' => 'forbidden',
            'successful' => false,
            'message' => 'Forbidden Request.',
        ],
        'not_found' => [
            'code' => 40400,
            'status' => 'not found',
            'successful' => false,
            'message' => 'Resource was not found.',
        ],
        'duplicate' => [
            'code' => 40900,
            'status' => 'duplicate',
            'successful' => false,
            'message' => 'Resource already exist.',
        ],
        'unprocessable_entity' => [
            'code' => 42200,
            'status' => 'unprocessable entity',
            'successful' => false,
            'message' => 'An invalid data was supplied. See validation errors in data',
        ],
        'server_error' => [
            'code' => 50000,
            'status' => 'server error',
            'successful' => false,
            'message' => 'An unexpected server exception occured.',
        ],
        'existing_content_sucess' => [
            'code' => 20500,
            'status' => 'ok',
            'successful' => true,
            'message' => 'Record exist, thank you for your time.',
        ],

        'tenant_not_identified' => [
            'code' => 40102,
            'status' => 'unauthorised',
            'successful' => false,
            'message' => 'Tenant could not be identified by request data.',
        ],
    ],
];
