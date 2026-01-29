<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Books API",
 *     version="1.0.0",
 *     description="API para la gestión de libros y autores con autenticación JWT"
 * )
 *
 * @OA\Server(
 *     url="/api",
 *     description="API Server"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT"
 * )
 */
abstract class Controller
{
    //
}
