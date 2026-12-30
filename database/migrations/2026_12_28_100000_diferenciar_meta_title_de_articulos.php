<?php

use App\Support\Blog\ArticulosPublicos;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 31 artículos tenían el <title> idéntico al H1 (aviso de Semrush, dic-2026).
 * El H1 no cambia; el meta title se reescribe para cubrir otra forma de buscar
 * lo mismo. Solo toca los que siguen iguales: respeta lo editado en el panel.
 */
return new class extends Migration
{
    private const TITULOS = [
        'agentes-de-ia-con-n8n' => 'Agentes de IA con n8n: guía para crear el primero',
        'shopify-vs-woocommerce' => 'Shopify, WooCommerce o Tiendanube: comparativa',
        'looker-studio' => 'Looker Studio en español: cómo crear tus dashboards',
        'plataformas-para-crear-aplicaciones-moviles' => 'Plataformas para crear apps móviles: cuál te conviene',
        'ciclo-de-desarrollo-de-una-app' => 'Etapas del desarrollo de una app y qué se entrega',
        'como-crear-una-app-para-android' => 'Crear una app para Android: guía con pasos y requisitos',
        'diseno-de-aplicaciones-moviles' => 'Diseño de aplicaciones móviles: guía de UX y UI',
        'social-media-ads' => 'Social media ads: qué son y cómo funcionan',
        'herramientas-community-manager' => 'Herramientas para community manager: cuáles usar',
        'community-manager' => '¿Qué es un community manager y qué hace? Funciones',
        'que-es-social-media-marketing' => 'Social media marketing: qué es y cómo aplicarlo',
        'google-analytics-4' => 'GA4: guía para configurar Google Analytics 4',
        'google-tag-manager' => 'Qué es Google Tag Manager y cómo instalarlo',
        'que-es-google-analytics' => 'Google Analytics: qué es, para qué sirve y cómo funciona',
        'como-mejorar-la-velocidad-de-carga' => 'Mejorar la velocidad de carga de tu web: guía práctica',
        'como-medir-velocidad-de-carga' => 'Medir la velocidad de carga de tu web: cómo hacerlo',
        'cuanto-cuesta-google-ads' => 'Cuánto cuesta Google Ads en México: CPC y presupuesto',
        'ejemplos-de-google-ads' => 'Ejemplos de Google Ads: tipos y formatos de anuncios',
        'como-hacer-una-campana-google-ads' => 'Campaña en Google Ads: cómo crearla paso a paso',
        'automatizacion-de-marketing' => 'Qué es la automatización de marketing y cómo empezar',
        'que-es-la-automatizacion-de-procesos' => 'Automatización de procesos: qué es y ejemplos',
        'chatbot-whatsapp-business' => 'Chatbot para WhatsApp Business: guía para empresas',
        'como-crear-un-chatbot-para-whatsapp' => 'Crear un chatbot para WhatsApp: guía paso a paso',
        'n8n-que-es' => '¿Qué es n8n y para qué sirve? Casos de uso',
        'desarrollo-de-aplicaciones-web' => 'Desarrollo de aplicaciones web: guía para empresas',
        'cuanto-cuesta-una-pagina-web' => 'Cuánto cuesta una página web en México: precios',
        'como-crear-una-pagina-web' => 'Crear una página web paso a paso: guía para empezar',
        'cuanto-cuesta-el-posicionamiento-seo' => 'Precios de posicionamiento SEO en México: cuánto cuesta',
        'seo-local' => 'SEO local: guía para que te encuentren en tu ciudad',
        'consultor-seo' => 'Consultor SEO en México: cuándo contratar uno y qué hace',
        'que-es-seo' => 'Qué es SEO y cómo funciona: guía para empresas',
    ];

    public function up(): void
    {
        $articulos = DB::table('articulos')
            ->whereIn('slug', array_keys(self::TITULOS))
            ->get(['id', 'slug', 'titulo', 'meta_title']);

        foreach ($articulos as $a) {
            if (mb_strtolower(trim((string) $a->meta_title)) === mb_strtolower(trim($a->titulo))) {
                DB::table('articulos')->where('id', $a->id)->update(['meta_title' => self::TITULOS[$a->slug]]);
            }
        }

        // El query builder no dispara los eventos del modelo.
        ArticulosPublicos::olvidar();
    }

    public function down(): void
    {
        foreach (self::TITULOS as $slug => $titulo) {
            DB::table('articulos')
                ->where('slug', $slug)
                ->where('meta_title', $titulo)
                ->update(['meta_title' => DB::raw('titulo')]);
        }

        ArticulosPublicos::olvidar();
    }
};
