<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Services\TCPDFService;
use Illuminate\Cache\RateLimiting\Limit;
use App\Services\TCPDFService as ServicesTCPDFService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\IpUtils;


class AppServiceProvider extends ServiceProvider
{

    public function register(): void{
        $this->app->singleton(ServicesTCPDFService::class, function ($app) {
            return new ServicesTCPDFService();
        });
    }

    public function boot(): void{
        Schema::defaultStringLength(191);
        //Este RateLimiter sirve para validar los acceos por minuto para evitar ataques de fuerza bruta
        RateLimiter::for('acceso', function (Request $request) {
            //IP cliente
            $ip = $request->ip();

            //IPs Publicas Autorizadas 
            $ipsAutorizadas = [
                //Direcciones Optronics
                '45.167.92.2',
                '206.135.59.138',
                //Direcciones FIBREMEX
                '45.167.92.70',
                '170.247.226.26'
            ];

            //IPs Publicas internas
            $rangosInternos = [
                '10.0.0.0/8',
                '172.16.0.0/12',
                '192.168.0.0/16',
                '127.0.0.1',
                '::1',
                'fc00::/7'
            ];

            // Cualquier IP perteneciente a la red interna
            if (IpUtils::checkIp($ip, $rangosInternos)) {
                return Limit::perMinute(60)->by('interna:' . $ip);
            }
            // IP pública autorizada
            if (in_array($ip, $ipsAutorizadas, true)) {
                return Limit::perMinute(30)->by('autorizada:' . $ip);
            }
            // Cualquier otra IP pública
            return Limit::perMinute(10)->by('publica:' . $ip);
        });
        
        // Estos podrian usarse en algun momento, eran los anteriores
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(
                $request->user()?->id ?: $request->ip()
            );
        });
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
        RateLimiter::for('interno', function (Request $request) {
            return Limit::perMinute(120)->by(
                $request->user()?->id ?: $request->ip()
            );
        });
    }

    /*public function up(): void{
        Schema::create('notas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->text('descripcion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas');
    }*/
}