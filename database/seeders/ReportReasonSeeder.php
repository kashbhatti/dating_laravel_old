<?php

namespace Database\Seeders;

use App\Models\ReportReason;
use Illuminate\Database\Seeder;

class ReportReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reasons = [
            [
                "en" => "Harassment", "en-us" => "Harassment", 'fr-fr' => "Harcèlement", 'de-de' => "Belästigung", 'es-es' => "Acoso", 'it-it' => "Molestie", 'nl-nl' => "Pesten", 'sv-se' => "Trakasserier", 'pt-pt' => "Assédio"
            ],
            [
                "en" => "Inappropriate Content", "en-us" => "Inappropriate Content", 'fr-fr' => "Contenu Inapproprié", 'de-de' => "Unangemessene Inhalte", 'es-es' => "Contenido Inapropiado", 'it-it' => "Contenuto Inappropriato", 'nl-nl' => "Ongepaste Inhoud", 'sv-se' => "Olämpligt Innehåll", 'pt-pt' => "Conteúdo Inapropriado"
            ],
            [
                "en" => "Violation of Terms", "en-us" => "Violation of Terms", 'fr-fr' => "Violation des Conditions", 'de-de' => "Verstoß gegen die Bedingungen", 'es-es' => "Violación de los Términos", 'it-it' => "Violazione dei Termini", 'nl-nl' => "Schending van de Voorwaarden", 'sv-se' => "Brott mot Villkoren", 'pt-pt' => "Violação dos Termos"
            ],
            [
                "en" => "Offensive Language", "en-us" => "Offensive Language", 'fr-fr' => "Langage Offensant", 'de-de' => "Beleidigende Sprache", 'es-es' => "Lenguaje Ofensivo", 'it-it' => "Linguaggio Offensive", 'nl-nl' => "Aanstootgevende Taal", 'sv-se' => "Stötande Språk", 'pt-pt' => "Linguagem Ofensiva"
            ],
            [
                "en" => "Disrespectful Behaviour", "en-us" => "Disrespectful Behaviour", 'fr-fr' => "Comportement Irrespectueux", 'de-de' => "Respektloses Verhalten", 'es-es' => "Comportamiento Irrespetuoso", 'it-it' => "Comportamento Irrespectoso", 'nl-nl' => "Respectloos Gedrag", 'sv-se' => "Respektlöst Beteende", 'pt-pt' => "Comportamento Desrespeitoso"
            ],
            [
                "en" => "Threats", "en-us" => "Threats", 'fr-fr' => "Menaces", 'de-de' => "Bedrohungen", 'es-es' => "Amenazas", 'it-it' => "Minacce", 'nl-nl' => "Bedreigingen", 'sv-se' => "Hot", 'pt-pt' => "Ameaças"
            ],
            [
                "en" => "Catfishing", "en-us" => "Catfishing", 'fr-fr' => "Usurpation d'Identité", 'de-de' => "Identitätsbetrug", 'es-es' => "Suplantación de Identidad", 'it-it' => "Falsità d'Identità", 'nl-nl' => "Identiteitsfraude", 'sv-se' => "Identitetsbedrägeri", 'pt-pt' => "Falsidade de Identidade"
            ],
            [
                "en" => "Unwanted Advances", "en-us" => "Unwanted Advances", 'fr-fr' => "Avances Non Désirées", 'de-de' => "Unerwünschte Annäherungsversuche", 'es-es' => "Avances No Deseados", 'it-it' => "Avances Non Desiderati", 'nl-nl' => "Ongewenste Naderingen", 'sv-se' => "Oönskade Framstötar", 'pt-pt' => "Avanços Indesejados"
            ],
            [
                "en" => "Unsolicited Explicit Content", "en-us" => "Unsolicited Explicit Content", 'fr-fr' => "Contenu Explicite Non Sollicité", 'de-de' => "Unaufgeforderte Explizite Inhalte", 'es-es' => "Contenido Explícito No Solicitado", 'it-it' => "Contenuto Esplicito Non Richiesto", 'nl-nl' => "Ongevraagde Expliciete Inhoud", 'sv-se' => "Oönskat Explicit Innehåll", 'pt-pt' => "Conteúdo Explícito Não Solicitado"
            ],
            [
                "en" => "Privacy Concerns", "en-us" => "Privacy Concerns", 'fr-fr' => "Problèmes de Confidentialité", 'de-de' => "Datenschutzbedenken", 'es-es' => "Preocupaciones de Privacidad", 'it-it' => "Preoccupazioni sulla Privacy", 'nl-nl' => "Privacyzorgen", 'sv-se' => "Integritetsproblem", 'pt-pt' => "Preocupações com a Privacidade"
            ],
            [
                "en" => "Scam or Spam", "en-us" => "Scam or Spam", 'fr-fr' => "Arnaque ou Spam", 'de-de' => "Betrug oder Spam", 'es-es' => "Estafa o Spam", 'it-it' => "Truffa o Spam", 'nl-nl' => "Oplichting of Spam", 'sv-se' => "Bedrägeri eller Skräppost", 'pt-pt' => "Golpe ou Spam"
            ],
            [
                "en" => "Something else", "en-us" => "Something else", 'fr-fr' => "Autre chose", 'de-de' => "Etwas anderes", 'es-es' => "Otra cosa", 'it-it' => "Qualcos'altro", 'nl-nl' => "Iets anders", 'sv-se' => "Något annat", 'pt-pt' => "Outra coisa"
            ],
        ];

        foreach ($reasons as $reason) {
            ReportReason::create([
                'reason' => $reason,
            ]);
        }
    }
}
