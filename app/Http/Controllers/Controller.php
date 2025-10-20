<?php

namespace App\Http\Controllers;
/**
 * @OA\Info(
 * version="1.0.0",
 * title="My CMS API Documentation",
 * ...
 * )
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="JWT",
 * in="header",
 * name="Authorization"
 * )
 */
abstract class Controller
{
    //
}
