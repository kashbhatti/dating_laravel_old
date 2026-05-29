<?php

namespace Database\Seeders;

use App\Models\LanguageLineCustom;
use Illuminate\Database\Seeder;

class LanguageFrontSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lines = collect([
            [
                'validation',
                'required',
                ["en" => 'The :attribute field is required.', "en-us" => 'The :attribute field is required.', 'fr-fr' => 'Le champ :attribute est obligatoire.', 'de-de' => 'Das Feld :attribute ist erforderlich.', 'es-es' => 'El campo :attribute es obligatorio.', 'it-it' => 'Il campo :attribute è obbligatorio.', 'nl-nl' => 'Het veld :attribute is verplicht.', 'sv-se' => 'Fältet :attribute är obligatoriskt.', 'pt-pt' => 'O campo :attribute é obrigatório.'],
            ],
            [
                'validation',
                'exists',
                ["en" => 'The :attribute field is required.', "en-us" => 'The :attribute field is required.', 'fr-fr' => 'Le champ :attribute est obligatoire.', 'de-de' => 'Das Feld :attribute ist erforderlich.', 'es-es' => 'El campo :attribute es obligatorio.', 'it-it' => 'Il campo :attribute è obbligatorio.', 'nl-nl' => 'Het veld :attribute is verplicht.', 'sv-se' => 'Fältet :attribute är obligatoriskt.', 'pt-pt' => 'O campo :attribute é obrigatório.'],
            ],
            [
                'validation',
                'unique',
                ["en" => 'The :attribute already exists.', "en-us" => 'The :attribute already exists.', 'fr-fr' => 'Le :attribute existe déjà.', 'de-de' => 'Das :attribute existiert bereits.', 'es-es' => 'El :attribute ya existe.', 'it-it' => 'Il :attribute esiste già.', 'nl-nl' => 'De :attribute bestaat al.', 'sv-se' => 'Fältet :attribute finns redan.', 'pt-pt' => 'O :attribute já existe.'],
            ],
            [
                'ui',
                'login',
                ["en" => 'Log In', "en-us" => 'Log In', 'fr-fr' => 'Se connecter', 'de-de' => 'Anmelden', 'es-es' => 'Iniciar sesión', 'it-it' => 'Accedi', 'nl-nl' => 'Inloggen', 'sv-se' => 'Logga in', 'pt-pt' => 'Entrar'],
            ],
            [
                'ui',
                'interested_in',
                ["en" => 'Who are you interested in?', "en-us" => 'Who are you interested in?', 'fr-fr' => 'Qui vous intéresse ?', 'de-de' => 'Für wen interessieren Sie sich?', 'es-es' => '¿Quién te interesa?', 'it-it' => 'Chi ti interessa?', 'nl-nl' => 'In wie bent u geïnteresseerd?', 'sv-se' => 'Vem är du intresserad av?', 'pt-pt' => 'Em quem você está interessado?'],
            ],
            [
                'ui',
                'between_ages',
                ["en" => 'Between ages:', "en-us" => 'Between ages:', 'fr-fr' => 'Entre les âges :', 'de-de' => 'Zwischen den Altersgruppen:', 'es-es' => 'Entre edades:', 'it-it' => 'Tra le età:', 'nl-nl' => 'Tussen leeftijden:', 'sv-se' => 'Mellan åldrar:', 'pt-pt' => 'Entre idades:'],
            ],
            [
                'ui',
                'and',
                ["en" => 'and', "en-us" => 'and', 'fr-fr' => 'et', 'de-de' => 'und', 'es-es' => 'y', 'it-it' => 'e', 'nl-nl' => 'en', 'sv-se' => 'och', 'pt-pt' => 'e'],
            ],
            [
                'ui',
                'your_town',
                ["en" => 'Your town/city', "en-us" => 'Your town/city', 'fr-fr' => 'Votre ville', 'de-de' => 'Ihre Stadt', 'es-es' => 'Tu ciudad', 'it-it' => 'La tua città', 'nl-nl' => 'Uw stad', 'sv-se' => 'Din stad', 'pt-pt' => 'Sua cidade'],
            ],
            [
                'ui',
                'country',
                ["en" => 'Country', "en-us" => 'Country', 'fr-fr' => 'Pays', 'de-de' => 'Land', 'es-es' => 'País', 'it-it' => 'Paese', 'nl-nl' => 'Land', 'sv-se' => 'Land', 'pt-pt' => 'País'],
            ],
            [
                'ui',
                'login',
                ["en" => 'Log In', "en-us" => 'Log In', 'fr-fr' => 'Se connecter', 'de-de' => 'Anmelden', 'es-es' => 'Iniciar sesión', 'it-it' => 'Accedi', 'nl-nl' => 'Inloggen', 'sv-se' => 'Logga in', 'pt-pt' => 'Entrar'],
            ],
            [
                'ui',
                'clear',
                ["en" => 'Clear', "en-us" => 'Clear', 'fr-fr' => 'Effacer', 'de-de' => 'Löschen', 'es-es' => 'Borrar', 'it-it' => 'Cancella', 'nl-nl' => 'Wissen', 'sv-se' => 'Rensa', 'pt-pt' => 'Limpar'],
            ],
            [
                'ui',
                'continue',
                ["en" => 'Continue', "en-us" => 'Continue', 'fr-fr' => 'Continuer', 'de-de' => 'Fortsetzen', 'es-es' => 'Continuar', 'it-it' => 'Continua', 'nl-nl' => 'Doorgaan', 'sv-se' => 'Fortsätt', 'pt-pt' => 'Continuar'],
            ],
            [
                'orientation',
                'male_straight',
                ["en" => "I’m a man seeking a woman", "en-us" => "I’m a man seeking a woman", 'fr-fr' => "Je suis un homme à la recherche d'une femme", 'de-de' => "Ich bin ein Mann auf der Suche nach einer Frau", 'es-es' => "Soy un hombre que busca una mujer", 'it-it' => "Sono un uomo in cerca di una donna", 'pt-pt' => "Sou um homem à procura de uma mulher"],
            ],
            [
                'orientation',
                'female_straight',
                ["en" => "I’m a woman seeking a man", "en-us" => "I’m a woman seeking a man", 'fr-fr' => "Je suis une femme à la recherche d'un homme", 'de-de' => "Ich bin eine Frau auf der Suche nach einem Mann", 'es-es' => "Soy una mujer que busca un hombre", 'it-it' => "Sono una donna in cerca di un uomo", 'pt-pt' => "Sou uma mulher à procura de um homem"],
            ],
            [
                'orientation',
                'male_gay',
                ["en" => "I’m a man seeking a man", "en-us" => "I’m a man seeking a man", 'fr-fr' => "Je suis un homme à la recherche d'un homme", 'de-de' => "Ich bin ein Mann auf der Suche nach einem Mann", 'es-es' => "Soy un hombre que busca un hombre", 'it-it' => "Sono un uomo in cerca di un uomo", 'pt-pt' => "Sou um homem à procura de um homem"],
            ],
            [
                'orientation',
                'female_gay',
                ["en" => "I’m a woman seeking a woman", "en-us" => "I’m a woman seeking a woman", 'fr-fr' => "Je suis une femme à la recherche d'une femme", 'de-de' => "Ich bin eine Frau auf der Suche nach einer Frau", 'es-es' => "Soy una mujer que busca una mujer", 'it-it' => "Sono una donna in cerca di una donna", 'pt-pt' => "Sou uma mulher à procura de uma mulher"],
            ],
            [
                'orientation',
                'male_bi',
                ["en" => "I’m a man seeking everyone", "en-us" => "I’m a man seeking everyone", 'fr-fr' => "Je suis un homme qui cherche tout le monde", 'de-de' => "Ich bin ein Mann, der jeden sucht", 'es-es' => "Soy un hombre que busca a todos", 'it-it' => "Sono un uomo che cerca tutti", 'pt-pt' => "Sou um homem à procura de todos"],
            ],
            [
                'orientation',
                'female_bi',
                ["en" => "I’m a woman seeking everyone", "en-us" => "I’m a woman seeking everyone", 'fr-fr' => "Je suis une femme qui cherche tout le monde", 'de-de' => "Ich bin eine Frau, die jeden sucht", 'es-es' => "Soy una mujer que busca a todos", 'it-it' => "Sono una donna che cerca tutti", 'pt-pt' => "Sou uma mulher à procura de todos"],
            ],
            [
                'ui',
                'city_name',
                ["en" => "Start typing a city name...", "en-us" => "Start typing a city name...", 'fr-fr' => "Commencez à taper le nom d'une ville...", 'de-de' => "Beginnen Sie mit der Eingabe eines Stadtnamens...", 'es-es' => "Empieza a escribir el nombre de una ciudad...", 'it-it' => "Inizia a digitare il nome di una città...", 'nl-nl' => "Begin met het typen van een stadsnaam...", 'sv-se' => "Börja skriva ett stadsnamn...", 'pt-pt' => "Comece a digitar o nome de uma cidade..."],
            ],
            [
                'ui',
                'enter_city',
                ["en" => "Enter your city", "en-us" => "Enter your city", 'fr-fr' => "Entrez votre ville", 'de-de' => "Geben Sie Ihre Stadt ein", 'es-es' => "Introduce tu ciudad", 'it-it' => "Inserisci la tua città", 'nl-nl' => "Voer uw stad in", 'sv-se' => "Ange din stad", 'pt-pt' => "Digite sua cidade"],
            ],
            [
                'ui',
                'choose_country',
                ["en" => "Choose country...", "en-us" => "Choose country...", 'fr-fr' => "Choisir le pays...", 'de-de' => "Land wählen...", 'es-es' => "Elige país...", 'it-it' => "Scegli il paese...", 'nl-nl' => "Kies land...", 'sv-se' => "Välj land...", 'pt-pt' => "Escolha o país..."],
            ],
            [
                'notification',
                'data_clear',
                ["en" => "Data cleared.", "en-us" => "Data cleared.", 'fr-fr' => "Données effacées.", 'de-de' => "Daten gelöscht.", 'es-es' => "Datos borrados.", 'it-it' => "Dati cancellati.", 'nl-nl' => "Gegevens gewist.", 'sv-se' => "Data rensad.", 'pt-pt' => "Dados apagados."],
            ],
            [
                'ui',
                'distance',
                ["en" => "Distance", "en-us" => "Distance", 'fr-fr' => "Distance", 'de-de' => "Entfernung", 'es-es' => "Distancia", 'it-it' => "Distanza", 'nl-nl' => "Afstand", 'sv-se' => "Avstånd", 'pt-pt' => "Distância"],
            ],
            [
                'ui',
                'like',
                ["en" => "Like", "en-us" => "Like", 'fr-fr' => "J'aime", 'de-de' => "Gefällt mir", 'es-es' => "Me gusta", 'it-it' => "Mi piace", 'nl-nl' => "Leuk vinden", 'sv-se' => "Gilla", 'pt-pt' => "Curtir"],
            ],
            [
                'ui',
                'decline',
                ["en" => "Decline", "en-us" => "Decline", 'fr-fr' => "Décliner", 'de-de' => "Ablehnen", 'es-es' => "Rechazar", 'it-it' => "Rifiuta", 'nl-nl' => "Afwijzen", 'sv-se' => "Avböja", 'pt-pt' => "Recusar"],
            ],
            [
                'ui',
                'message',
                ["en" => "Message", "en-us" => "Message", 'fr-fr' => "Message", 'de-de' => "Nachricht", 'es-es' => "Mensaje", 'it-it' => "Messaggio", 'nl-nl' => "Bericht", 'sv-se' => "Meddelande", 'pt-pt' => "Mensagem"],
            ],
            [
                'ui',
                'age',
                ["en" => "Age", "en-us" => "Age", 'fr-fr' => "Âge", 'de-de' => "Alter", 'es-es' => "Edad", 'it-it' => "Età", 'nl-nl' => "Leeftijd", 'sv-se' => "Ålder", 'pt-pt' => "Idade"],
            ],
            [
                'ui',
                'discover',
                ["en" => "Discover", "en-us" => "Discover", 'fr-fr' => "Découvrir", 'de-de' => "Entdecken", 'es-es' => "Descubrir", 'it-it' => "Scopri", 'nl-nl' => "Ontdekken", 'sv-se' => "Upptäck", 'pt-pt' => "Descobrir"],
            ],
            [
                'ui',
                'search_profiles',
                ["en" => "Search Profiles", "en-us" => "Search Profiles", 'fr-fr' => "Rechercher des profils", 'de-de' => "Profile suchen", 'es-es' => "Buscar perfiles", 'it-it' => "Cerca profili", 'nl-nl' => "Profielen zoeken", 'sv-se' => "Sök profiler", 'pt-pt' => "Procurar perfis"],
            ],
            [
                'ui',
                'search',
                ["en" => "Search", "en-us" => "Search", 'fr-fr' => "Rechercher", 'de-de' => "Suche", 'es-es' => "Buscar", 'it-it' => "Cerca", 'nl-nl' => "Zoeken", 'sv-se' => "Sök", 'pt-pt' => "Procurar"],
            ],
            [
                'ui',
                'dashboard',
                ["en" => "Dashboard", "en-us" => "Dashboard", 'fr-fr' => "Tableau de bord", 'de-de' => "Instrumententafel", 'es-es' => "Tablero", 'it-it' => "Cruscotto", 'nl-nl' => "Dashboard", 'sv-se' => "Instrumentbräda", 'pt-pt' => "Painel de controle"],
            ],
            [
                'ui',
                'filters',
                ["en" => "Filters", "en-us" => "Filters", 'fr-fr' => "Filtres", 'de-de' => "Filter", 'es-es' => "Filtros", 'it-it' => "Filtri", 'nl-nl' => "Filters", 'sv-se' => "Filter", 'pt-pt' => "Filtros"],
            ],
            [
                'ui',
                'email',
                ["en" => "Email", "en-us" => "Email", 'fr-fr' => "Email", 'de-de' => "E-Mail", 'es-es' => "Correo electrónico", 'it-it' => "Email", 'nl-nl' => "E-mail", 'sv-se' => "E-post", 'pt-pt' => "Email"],
            ],
            [
                'ui',
                'password',
                ["en" => "Password", "en-us" => "Password", 'fr-fr' => "Mot de passe", 'de-de' => "Passwort", 'es-es' => "Contraseña", 'it-it' => "Password", 'nl-nl' => "Wachtwoord", 'sv-se' => "Lösenord", 'pt-pt' => "Senha"],
            ],
            [
                'ui',
                'register',
                ["en" => "Register", "en-us" => "Register", 'fr-fr' => "S'inscrire", 'de-de' => "Registrieren", 'es-es' => "Registrarse", 'it-it' => "Registrati", 'nl-nl' => "Registreren", 'sv-se' => "Registrera", 'pt-pt' => "Registar"],
            ],
            [
                'ui',
                'remember_me',
                ["en" => "Remember me", "en-us" => "Remember me", 'fr-fr' => "Se souvenir de moi", 'de-de' => "Erinnere dich an mich", 'es-es' => "Recuérdame", 'it-it' => "Ricordati di me", 'nl-nl' => "Onthoud mij", 'sv-se' => "Kom ihåg mig", 'pt-pt' => "Lembre de mim"],
            ],
            [
                'ui',
                'forgot_password',
                ["en" => "Forgot your password?", "en-us" => "Forgot your password?", 'fr-fr' => "Mot de passe oublié ?", 'de-de' => "Passwort vergessen?", 'es-es' => "¿Olvidaste tu contraseña?", 'it-it' => "Hai dimenticato la password?", 'nl-nl' => "Wachtwoord vergeten?", 'sv-se' => "Glömt ditt lösenord?", 'pt-pt' => "Esqueceu sua senha?"],
            ],
            [
                'ui',
                'email_link',
                ["en" => "Email password reset link", "en-us" => "Email password reset link", 'fr-fr' => "Lien de réinitialisation du mot de passe par email", 'de-de' => "E-Mail-Passwort-Zurücksetzungslink", 'es-es' => "Enlace de restablecimiento de contraseña por correo electrónico", 'it-it' => "Link per reimpostare la password via email", 'nl-nl' => "E-mail wachtwoord reset link", 'sv-se' => "E-postlänk för återställning av lösenord", 'pt-pt' => "Link de redefinição de senha por e-mail"],
            ],
            [
                'ui_text',
                'forgot_text',
                [
                    "en" => "Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.",
                    "en-us" => "Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.",
                    'fr-fr' => "Vous avez oublié votre mot de passe ? Pas de problème. Indiquez-nous simplement votre adresse e-mail et nous vous enverrons un lien de réinitialisation du mot de passe qui vous permettra d'en choisir un nouveau.",
                    'de-de' => "Haben Sie Ihr Passwort vergessen? Kein Problem. Teilen Sie uns einfach Ihre E-Mail-Adresse mit und wir senden Ihnen einen Link zum Zurücksetzen des Passworts, mit dem Sie ein neues auswählen können.",
                    'es-es' => "¿Olvidaste tu contraseña? No hay problema. Simplemente indícanos tu dirección de correo electrónico y te enviaremos un enlace para restablecer la contraseña que te permitirá elegir una nueva.",
                    'it-it' => "Hai dimenticato la password? Nessun problema. Basta farci sapere il tuo indirizzo email e ti invieremo un link per reimpostare la password che ti permetterà di sceglierne una nuova.",
                    'nl-nl' => "Wachtwoord vergeten? Geen probleem. Laat ons gewoon uw e-mailadres weten en we sturen u een link om uw wachtwoord opnieuw in te stellen waarmee u een nieuw wachtwoord kunt kiezen.",
                    'sv-se' => "Glömt ditt lösenord? Inga problem. Låt oss bara veta din e-postadress så skickar vi dig en länk för att återställa ditt lösenord som gör att du kan välja ett nytt.",
                    'pt-pt' => "Esqueceu sua senha? Sem problema. Basta nos informar seu endereço de e-mail e nós lhe enviaremos um link para redefinir sua senha que permitirá que você escolha uma nova."
                ],
            ],
            [
                'ui',
                'profile',
                ["en" => "Profile", "en-us" => "Profile", 'fr-fr' => "Profil", 'de-de' => "Profil", 'es-es' => "Perfil", 'it-it' => "Profilo", 'nl-nl' => "Profiel", 'sv-se' => "Profil", 'pt-pt' => "Perfil"],
            ],
            [
                'ui',
                'account',
                ["en" => "Account", "en-us" => "Account", 'fr-fr' => "Compte", 'de-de' => "Konto", 'es-es' => "Cuenta", 'it-it' => "Account", 'nl-nl' => "Account", 'sv-se' => "Konto", 'pt-pt' => "Conta"],
            ],
            [
                'ui',
                'logout',
                ["en" => "Log Out", "en-us" => "Log Out", 'fr-fr' => "Se déconnecter", 'de-de' => "Abmelden", 'es-es' => "Cerrar sesión", 'it-it' => "Disconnettersi", 'nl-nl' => "Uitloggen", 'sv-se' => "Logga ut", 'pt-pt' => "Sair"],
            ],
            [
                'ui',
                'last_online',
                ["en" => "Last online", "en-us" => "Last online", 'fr-fr' => "Dernière connexion", 'de-de' => "Zuletzt online", 'es-es' => "Último en línea", 'it-it' => "Ultimo online", 'nl-nl' => "Laatst online", 'sv-se' => "Senast online", 'pt-pt' => "Último online"],
            ],
            [
                'ui',
                'iam',
                ["en" => "I am", "en-us" => "I am", 'fr-fr' => "Je suis", 'de-de' => "Ich bin", 'es-es' => "Yo soy", 'it-it' => "Io sono", 'nl-nl' => "Ik ben", 'sv-se' => "Jag är", 'pt-pt' => "Eu sou"],
            ],
            [
                'ui',
                'member_profile',
                ["en" => "Member Profile", "en-us" => "Member Profile", 'fr-fr' => "Profil du membre", 'de-de' => "Mitgliederprofil", 'es-es' => "Perfil del miembro", 'it-it' => "Profilo del membro", 'nl-nl' => "Lidprofiel", 'sv-se' => "Medlemsprofil", 'pt-pt' => "Perfil do membro"],
            ],
            [
                'ui',
                'filters_age',
                ["en" => "From Age :min to :max", "en-us" => "From Age :min to :max", 'fr-fr' => "De :min à :max ans", 'de-de' => "Von :min bis :max Jahre", 'es-es' => "De :min a :max años", 'it-it' => "Dai :min ai :max anni", 'nl-nl' => "Van :min tot :max jaar", 'sv-se' => "Från :min till :max år", 'pt-pt' => "Dos :min aos :max anos"],
            ],
            [
                'ui',
                'filters_miles',
                ["en" => "Within :value miles", "en-us" => "Within :value miles", 'fr-fr' => "Dans un rayon de :value miles", 'de-de' => "Innerhalb von :value Meilen", 'es-es' => "Dentro de :value millas", 'it-it' => "Entro :value miglia", 'nl-nl' => "Binnen :value mijl", 'sv-se' => "Inom :value miles", 'pt-pt' => "Dentro de :value milhas"],
            ],
            [
                'ui',
                'filters_km',
                ["en" => "Within :value km", "en-us" => "Within :value km", 'fr-fr' => "Dans un rayon de :value km", 'de-de' => "Innerhalb von :value km", 'es-es' => "Dentro de :value km", 'it-it' => "Entro :value km", 'nl-nl' => "Binnen :value km", 'sv-se' => "Inom :value km", 'pt-pt' => "Dentro de :value km"],
            ],
            [
                'validation',
                'min.numeric',
                ["en" => 'Height must be at least 130cm', "en-us" => 'Height must be at least 130cm', 'fr-fr' => 'La taille doit être d\'au moins 130 cm', 'de-de' => 'Die Höhe muss mindestens 130 cm betragen', 'es-es' => 'La altura debe ser al menos 130 cm', 'it-it' => 'L\'altezza deve essere di almeno 130 cm', 'nl-nl' => 'De hoogte moet minimaal 130 cm zijn', 'sv-se' => 'Höjden måste vara minst 130 cm', 'pt-pt' => 'A altura deve ser de pelo menos 130 cm'],
            ],
            [
                'validation',
                'max.numeric',
                ["en" => 'Height must be no more than 250cm', "en-us" => 'Height must be no more than 250cm', 'fr-fr' => 'La taille ne doit pas dépasser 250 cm', 'de-de' => 'Die Höhe darf 250 cm nicht überschreiten', 'es-es' => 'La altura no debe superar los 250 cm', 'it-it' => 'L\'altezza non deve superare i 250 cm', 'nl-nl' => 'De hoogte mag niet meer dan 250 cm zijn', 'sv-se' => 'Höjden får inte vara mer än 250 cm', 'pt-pt' => 'A altura não deve ultrapassar os 250 cm'],
            ],
            [
                'ui',
                'save',
                ["en" => "Save", "en-us" => "Save", 'fr-fr' => "Sauvegarder", 'de-de' => "Speichern", 'es-es' => "Guardar", 'it-it' => "Salva", 'nl-nl' => "Opslaan", 'sv-se' => "Spara", 'pt-pt' => "Salvar"],
            ],
            [
                'ui',
                'height',
                ["en" => "Height (cm)", "en-us" => "Height (cm)", 'fr-fr' => "Taille (cm)", 'de-de' => "Höhe (cm)", 'es-es' => "Altura (cm)", 'it-it' => "Altezza (cm)", 'nl-nl' => "Lengte (cm)", 'sv-se' => "Längd (cm)", 'pt-pt' => "Altura (cm)"],
            ],
            [
                'filepond',
                'photos_not_uploaded',
                ["en" => "Images are not uploaded until you click 'Save Images'", "en-us" => "Images are not uploaded until you click 'Save Images'", 'fr-fr' => "Les images ne sont pas téléchargées tant que vous n'avez pas cliqué sur 'Enregistrer les images'", 'de-de' => "Bilder werden erst hochgeladen, wenn Sie auf 'Bilder speichern' klicken", 'es-es' => "Las imágenes no se cargan hasta que haces clic en 'Guardar imágenes'", 'it-it' => "Le immagini non vengono caricate fino a quando non si fa clic su 'Salva immagini'", 'nl-nl' => "Afbeeldingen worden pas geüpload als u op 'Afbeeldingen opslaan' klikt", 'sv-se' => "Bilder laddas inte upp förrän du klickar på 'Spara bilder'", 'pt-pt' => "As imagens não são carregadas até você clicar em 'Salvar Imagens'"],
            ],
            [
                'filepond',
                'save_images',
                ["en" => "Save Images", "en-us" => "Save Images", 'fr-fr' => "Enregistrer les images", 'de-de' => "Bilder speichern", 'es-es' => "Guardar imágenes", 'it-it' => "Salva immagini", 'nl-nl' => "Afbeeldingen opslaan", 'sv-se' => "Spara bilder", 'pt-pt' => "Salvar Imagens"],
            ],
            [
                'filepond',
                'idle',
                [
                    "en" => "Drag & Drop your photos here or click to Browse",
                    "en-us" => "Drag & Drop your photos here or click to Browse",
                    'fr-fr' => "Glissez et déposez vos photos ici ou cliquez pour parcourir",
                    'de-de' => "Ziehen Sie Ihre Fotos hierher oder klicken Sie zum Durchsuchen",
                    'es-es' => "Arrastra y suelta tus fotos aquí o haz clic para buscar",
                    'it-it' => "Trascina e rilascia le tue foto qui o fai clic per sfogliare",
                    'nl-nl' => "Sleep en zet je foto's hier neer of klik om te bladeren",
                    'sv-se' => "Dra och släpp dina foton här eller klicka för att bläddra",
                    'pt-pt' => "Arraste e solte suas fotos aqui ou clique para navegar"
                ]
            ],
            [
                'filepond',
                'file_processing',
                ["en" => "Processing…", "en-us" => "Processing…", 'fr-fr' => "Traitement…", 'de-de' => "Verarbeitung…", 'es-es' => "Procesando…", 'it-it' => "Elaborazione…", 'nl-nl' => "Bezig met verwerken…", 'sv-se' => "Bearbetar…", 'pt-pt' => "Processando…"],
            ],
            [
                'filepond',
                'file_processing_complete',
                ["en" => "Processing complete", "en-us" => "Processing complete", 'fr-fr' => "Traitement terminé", 'de-de' => "Verarbeitung abgeschlossen", 'es-es' => "Procesamiento completo", 'it-it' => "Elaborazione completata", 'nl-nl' => "Verwerking voltooid", 'sv-se' => "Bearbetning klar", 'pt-pt' => "Processamento concluído"],
            ],
            [
                'filepond',
                'max_file_size_exceeded',
                ["en" => "Image is too large", "en-us" => "Image is too large", 'fr-fr' => "L'image est trop grande", 'de-de' => "Bild ist zu groß", 'es-es' => "La imagen es demasiado grande", 'it-it' => "L'immagine è troppo grande", 'nl-nl' => "Afbeelding is te groot", 'sv-se' => "Bild är för stor", 'pt-pt' => "A imagem é muito grande"],
            ],
            [
                'filepond',
                'max_file_size',
                ["en" => "Maximum image size is {filesize}", "en-us" => "Maximum image size is {filesize}", 'fr-fr' => "La taille maximale de l'image est de {filesize}", 'de-de' => "Die maximale Bildgröße beträgt {filesize}", 'es-es' => "El tamaño máximo de la imagen es {filesize}", 'it-it' => "La dimensione massima dell'immagine è {filesize}", 'nl-nl' => "De maximale afbeeldingsgrootte is {filesize}", 'sv-se' => "Maximal bildstorlek är {filesize}", 'pt-pt' => "O tamanho máximo da imagem é {filesize}"],
            ],
            [
                'photos',
                'heading',
                ["en" => "My Photos", "en-us" => "My Photos", 'fr-fr' => "Mes photos", 'de-de' => "Meine Fotos", 'es-es' => "Mis fotos", 'it-it' => "Le mie foto", 'nl-nl' => "Mijn foto's", 'sv-se' => "Mina foton", 'pt-pt' => "Minhas fotos."],
            ],
            [
                'photos',
                'title',
                ["en" => "Update your photos.", "en-us" => "Update your photos.", 'fr-fr' => "Mettez à jour vos photos.", 'de-de' => "Aktualisieren Sie Ihre Fotos.", 'es-es' => "Actualiza tus fotos.", 'it-it' => "Aggiorna le tue foto.", 'nl-nl' => "Werk uw foto's bij.", 'sv-se' => "Uppdatera dina foton.", 'pt-pt' => "Atualize suas fotos."],
            ],
            [
                'ui',
                'profile_description',
                ["en" => "Profile Description", "en-us" => "Profile Description", 'fr-fr' => "Description du profil", 'de-de' => "Profilbeschreibung", 'es-es' => "Descripción del perfil", 'it-it' => "Descrizione del profilo", 'nl-nl' => "Profielbeschrijving", 'sv-se' => "Profilbeskrivning", 'pt-pt' => "Descrição do perfil"],
            ],
            [
                'ui',
                'update_profile',
                ["en" => "Update your description.", "en-us" => "Update your description.", 'fr-fr' => "Mettez à jour votre description.", 'de-de' => "Aktualisieren Sie Ihre Beschreibung.", 'es-es' => "Actualiza tu descripción.", 'it-it' => "Aggiorna la tua descrizione.", 'nl-nl' => "Werk uw beschrijving bij.", 'sv-se' => "Uppdatera din beskrivning.", 'pt-pt' => "Atualize sua descrição."],
            ],
            [
                'ui',
                'main_questions',
                ["en" => "Click here for Main Questions...", "en-us" => "Click here for Main Questions...", 'fr-fr' => "Cliquez ici pour les questions principales...", 'de-de' => "Klicken Sie hier für Hauptfragen...", 'es-es' => "Haga clic aquí para preguntas principales...", 'it-it' => "Clicca qui per le domande principali...", 'nl-nl' => "Klik hier voor hoofdvragen...", 'sv-se' => "Klicka här för huvudfrågor...", 'pt-pt' => "Clique aqui para perguntas principais..."],
            ],
            [
                'ui',
                'empty_questions',
                ["en" => "no questions", "en-us" => "no questions", 'fr-fr' => "aucune question", 'de-de' => "keine Fragen", 'es-es' => "sin preguntas", 'it-it' => "nessuna domanda", 'nl-nl' => "geen vragen", 'sv-se' => "inga frågor", 'pt-pt' => "nenhuma pergunta"],
            ],
            [
                'ui',
                'profile_address',
                ["en" => "Profile Address", "en-us" => "Profile Address", 'fr-fr' => "Adresse du profil", 'de-de' => "Profiladresse", 'es-es' => "Dirección del perfil", 'it-it' => "Indirizzo del profilo", 'nl-nl' => "Profieladres", 'sv-se' => "Profiladress", 'pt-pt' => "Endereço do perfil"],
            ],
            [
                'ui',
                'profile_address',
                ["en" => "Current location.", "en-us" => "Current location.", 'fr-fr' => "Emplacement actuel.", 'de-de' => "Aktueller Standort.", 'es-es' => "Ubicación actual.", 'it-it' => "Posizione attuale.", 'nl-nl' => "Huidige locatie.", 'sv-se' => "Nuvarande plats.", 'pt-pt' => "Localização atual."],
            ],
            [
                'ui',
                'city',
                ["en" => "City", "en-us" => "City", 'fr-fr' => "Ville", 'de-de' => "Stadt", 'es-es' => "Ciudad", 'it-it' => "Città", 'nl-nl' => "Stad", 'sv-se' => "Stad", 'pt-pt' => "Cidade"],
            ],
            [
                'ui',
                'approx_location',
                ["en" => "Approximate location", "en-us" => "Approximate location", 'fr-fr' => "Emplacement approximatif", 'de-de' => "Ungefähre Lage", 'es-es' => "Ubicación aproximada", 'it-it' => "Posizione approssimativa", 'nl-nl' => "Geschatte locatie", 'sv-se' => "Ungefärlig plats", 'pt-pt' => "Localização aproximada"],
            ],
            [
                'ui',
                'update_location',
                ["en" => "Update your location", "en-us" => "Update your location", 'fr-fr' => "Mettez à jour votre emplacement", 'de-de' => "Aktualisieren Sie Ihren Standort", 'es-es' => "Actualiza tu ubicación", 'it-it' => "Aggiorna la tua posizione", 'nl-nl' => "Werk uw locatie bij", 'sv-se' => "Uppdatera din plats", 'pt-pt' => "Atualize sua localização"],
            ],
            [
                'ui',
                'no_results',
                ["en" => "No results", "en-us" => "No results", 'fr-fr' => "Aucun résultat", 'de-de' => "Keine Ergebnisse", 'es-es' => "No hay resultados", 'it-it' => "Nessun risultato", 'nl-nl' => "Geen resultaten", 'sv-se' => "Inga resultat", 'pt-pt' => "Sem resultados"],
            ],
            [
                'ui',
                'profile_information',
                ["en" => "Profile Information", "en-us" => "Profile Information", 'fr-fr' => "Informations sur le profil", 'de-de' => "Profilinformationen", 'es-es' => "Información del perfil", 'it-it' => "Informazioni sul profilo", 'nl-nl' => "Profielinformatie", 'sv-se' => "Profilinformation", 'pt-pt' => "Informações do perfil"],
            ],
            [
                'ui',
                'profile_update',
                ["en" => "Update your profile information.", "en-us" => "Update your profile information.", 'fr-fr' => "Mettez à jour les informations de votre profil.", 'de-de' => "Aktualisieren Sie Ihre Profilinformationen.", 'es-es' => "Actualiza la información de tu perfil.", 'it-it' => "Aggiorna le informazioni del tuo profilo.", 'nl-nl' => "Werk uw profielinformatie bij.", 'sv-se' => "Uppdatera din profilinformation.", 'pt-pt' => "Atualize as informações do seu perfil."],
            ],
            [
                'ui',
                'about_me',
                ["en" => "About Me", "en-us" => "About Me", 'fr-fr' => "À propos de moi", 'de-de' => "Über mich", 'es-es' => "Sobre mí", 'it-it' => "Su di me", 'nl-nl' => "Over mij", 'sv-se' => "Om mig", 'pt-pt' => "Sobre mim"],
            ],
            [
                'ui',
                'about_me_update',
                ["en" => "Update your details.", "en-us" => "Update your details.", 'fr-fr' => "Mettez à jour vos coordonnées.", 'de-de' => "Aktualisieren Sie Ihre Daten.", 'es-es' => "Actualiza tus datos.", 'it-it' => "Aggiorna i tuoi dettagli.", 'nl-nl' => "Werk uw gegevens bij.", 'sv-se' => "Uppdatera dina uppgifter.", 'pt-pt' => "Atualize seus detalhes."],
            ],
            [
                'ui',
                'home_life',
                ["en" => "Home Life", "en-us" => "Home Life", 'fr-fr' => "Vie à la maison", 'de-de' => "Heimleben", 'es-es' => "Vida en el hogar", 'it-it' => "Vita domestica", 'nl-nl' => "Huiselijk leven", 'sv-se' => "Hemliv", 'pt-pt' => "Vida em casa"],
            ],
            [
                'ui',
                'home_life_update',
                ["en" => "Update your home life details.", "en-us" => "Update your home life details.", 'fr-fr' => "Mettez à jour les détails de votre vie à la maison.", 'de-de' => "Aktualisieren Sie Ihre Details zum Privatleben.", 'es-es' => "Actualiza los detalles de tu vida en el hogar.", 'it-it' => "Aggiorna i dettagli della tua vita domestica.", 'nl-nl' => "Werk uw huiselijke leven bij.", 'sv-se' => "Uppdatera dina hemlevnadsdetaljer.", 'pt-pt' => "Atualize os detalhes da sua vida em casa."],
            ],
            [
                'ui',
                'hobbies',
                ["en" => "Hobbies", "en-us" => "Hobbies", 'fr-fr' => "Loisirs", 'de-de' => "Hobbys", 'es-es' => "Aficiones", 'it-it' => "Hobby", 'nl-nl' => "Hobby's", 'sv-se' => "Hobbies", 'pt-pt' => "Hobbies"],
            ],
            [
                'ui',
                'hobbies_update',
                ["en" => "Update your hobbies.", "en-us" => "Update your hobbies.", 'fr-fr' => "Mettez à jour vos loisirs.", 'de-de' => "Aktualisieren Sie Ihre Hobbys.", 'es-es' => "Actualiza tus aficiones.", 'it-it' => "Aggiorna i tuoi hobby.", 'nl-nl' => "Werk je hobby's bij.", 'sv-se' => "Uppdatera dina hobbies.", 'pt-pt' => "Atualize seus hobbies."],
            ],
            [
                'ui',
                'looking_for',
                ["en" => "I am looking for", "en-us" => "I am looking for", 'fr-fr' => "Je cherche", 'de-de' => "Ich suche", 'es-es' => "Estoy buscando", 'it-it' => "Sto cercando", 'nl-nl' => "Ik ben op zoek naar", 'sv-se' => "Jag letar efter", 'pt-pt' => "Estou procurando"],
            ],
            [
                'ui',
                'looking_for_update',
                ["en" => "Update the age group you are interested in.", "en-us" => "Update the age group you are interested in.", 'fr-fr' => "Mettez à jour la tranche d'âge qui vous intéresse.", 'de-de' => "Aktualisieren Sie die Altersgruppe, an der Sie interessiert sind.", 'es-es' => "Actualiza el grupo de edad que te interesa.", 'it-it' => "Aggiorna la fascia di età che ti interessa.", 'nl-nl' => "Werk de leeftijdsgroep bij waarin u geïnteresseerd bent.", 'sv-se' => "Uppdatera den åldersgrupp du är intresserad av.", 'pt-pt' => "Atualize o grupo etário que lhe interessa."],
            ],
            [
                'ui',
                'approved',
                ["en" => "approved", "en-us" => "approved", 'fr-fr' => "approuvé", 'de-de' => "genehmigt", 'es-es' => "aprobado", 'it-it' => "approvato", 'nl-nl' => "goedgekeurd", 'sv-se' => "godkänd", 'pt-pt' => "aprovado"],
            ],
            [
                'ui',
                'not_approved',
                ["en" => "not approved", "en-us" => "not approved", 'fr-fr' => "non approuvé", 'de-de' => "nicht genehmigt", 'es-es' => "no aprobado", 'it-it' => "non approvato", 'nl-nl' => "niet goedgekeurd", 'sv-se' => "inte godkänd", 'pt-pt' => "não aprovado"],
            ],
            [
                'ui',
                'photo_delete',
                ["en" => "Delete photo", "en-us" => "Delete photo", 'fr-fr' => "Supprimer la photo", 'de-de' => "Foto löschen", 'es-es' => "Eliminar foto", 'it-it' => "Elimina foto", 'nl-nl' => "Foto verwijderen", 'sv-se' => "Ta bort foto", 'pt-pt' => "Excluir foto"],
            ],
            [
                'ui',
                'your_photos',
                ["en" => "Your photos", "en-us" => "Your photos", 'fr-fr' => "Vos photos", 'de-de' => "Ihre Fotos", 'es-es' => "Tus fotos", 'it-it' => "Le tue foto", 'nl-nl' => "Je foto's", 'sv-se' => "Dina foton", 'pt-pt' => "Suas fotos"],
            ],
            [
                'ui',
                'move_up',
                ["en" => "Move up", "en-us" => "Move up", 'fr-fr' => "Monter", 'de-de' => "Nach oben bewegen", 'es-es' => "Mover hacia arriba", 'it-it' => "Sposta su", 'nl-nl' => "Naar boven verplaatsen", 'sv-se' => "Flytta upp", 'pt-pt' => "Mover para cima"],
            ],
            [
                'ui',
                'move_down',
                ["en" => "Move down", "en-us" => "Move down", 'fr-fr' => "Descendre", 'de-de' => "Nach unten bewegen", 'es-es' => "Mover hacia abajo", 'it-it' => "Sposta giù", 'nl-nl' => "Naar beneden verplaatsen", 'sv-se' => "Flytta ner", 'pt-pt' => "Mover para baixo"],
            ],
            [
                'ui',
                'view_profile',
                ["en" => "View Profile", "en-us" => "View Profile", 'fr-fr' => "Voir le profil", 'de-de' => "Profil ansehen", 'es-es' => "Ver perfil", 'it-it' => "Visualizza profilo", 'nl-nl' => "Bekijk profiel", 'sv-se' => "Visa profil", 'pt-pt' => "Ver perfil"],
            ],
            [
                'validation',
                'min.string',
                ["en" => 'The :attribute must be at least :min characters', "en-us" => 'The :attribute must be at least :min characters', 'fr-fr' => 'Le champ :attribute doit contenir au moins :min caractères', 'de-de' => 'Das :attribute muss mindestens :min Zeichen lang sein', 'es-es' => 'El campo :attribute debe tener al menos :min caracteres', 'it-it' => 'Il campo :attribute deve contenere almeno :min caratteri', 'nl-nl' => 'Het :attribute moet ten minste :min tekens bevatten', 'sv-se' => ':attribute måste vara minst :min tecken långt', 'pt-pt' => 'O campo :attribute deve ter pelo menos :min caracteres'],
            ],
            [
                'validation',
                'max.string',
                ["en" => 'The :attribute must be less than :min characters', "en-us" => 'The :attribute must be less than :min characters', 'fr-fr' => 'Le champ :attribute doit contenir moins de :min caractères', 'de-de' => 'Das :attribute muss weniger als :min Zeichen lang sein', 'es-es' => 'El campo :attribute debe tener menos de :min caracteres', 'it-it' => 'Il campo :attribute deve contenere meno di :min caratteri', 'nl-nl' => 'Het :attribute mag niet meer dan :min tekens bevatten', 'sv-se' => ':attribute måste vara mindre än :min tecken långt', 'pt-pt' => 'O campo :attribute deve ter menos de :min caracteres'],
            ],
            [
                'ui',
                'messages',
                ["en" => "Messages", "en-us" => "Messages", 'fr-fr' => "Messages", 'de-de' => "Nachrichten", 'es-es' => "Mensajes", 'it-it' => "Messaggi", 'nl-nl' => "Berichten", 'sv-se' => "Meddelanden", 'pt-pt' => "Mensagens"],
            ],
            [
                'auth',
                'failed',
                ["en" => "Invalid email/password", "en-us" => "Invalid email/password", 'fr-fr' => "Email/mot de passe invalide", 'de-de' => "Ungültige E-Mail/Passwort", 'es-es' => "Correo electrónico/contraseña inválidos", 'it-it' => "Email/password non validi", 'nl-nl' => "Ongeldige e-mail/wachtwoord", 'sv-se' => "Ogiltig e-post/lösenord", 'pt-pt' => "Email/senha inválidos"],
            ],
            [
                'ui',
                'blocks',
                ["en" => "Blocks", "en-us" => "Blocks", 'fr-fr' => "Blocs", 'de-de' => "Blöcke", 'es-es' => "Bloques", 'it-it' => "Blocchi", 'nl-nl' => "Blokken", 'sv-se' => "Blockerar", 'pt-pt' => "Blocos"],
            ],
            [
                'ui',
                'likes',
                ["en" => "Likes", "en-us" => "Likes", 'fr-fr' => "J'aime", 'de-de' => "Gefällt mir", 'es-es' => "Me gusta", 'it-it' => "Mi piace", 'nl-nl' => "Vind ik leuk", 'sv-se' => "Gillar", 'pt-pt' => "Curtidas"],
            ],
            [
                'ui',
                'views',
                ["en" => "Views", "en-us" => "Views", 'fr-fr' => "Vues", 'de-de' => "Ansichten", 'es-es' => "Vistas", 'it-it' => "Visualizzazioni", 'nl-nl' => "Weergaven", 'sv-se' => "Visningar", 'pt-pt' => "Visualizações"],
            ],
            [
                'ui',
                'last_seen',
                ["en" => "Last seen :time", "en-us" => "Last seen :time", 'fr-fr' => "Dernière visite :time", 'de-de' => "Zuletzt gesehen :time", 'es-es' => "Última vez visto :time", 'it-it' => "Ultimo accesso :time", 'nl-nl' => "Laatst gezien :time", 'sv-se' => "Senast sedd :time", 'pt-pt' => "Último visto :time"],
            ],
            [
                'ui',
                'mutual_likes_not_found',
                ["en" => "No mutual likes found.", "en-us" => "No mutual likes found.", 'fr-fr' => "Aucun like mutuel trouvé.", 'de-de' => "Keine gegenseitigen Likes gefunden.", 'es-es' => "No se encontraron me gusta mutuos.", 'it-it' => "Nessun mi piace reciproco trovato.", 'nl-nl' => "Geen wederzijdse likes gevonden.", 'sv-se' => "Inga ömsesidiga gillanden hittades.", 'pt-pt' => "Nenhum like mútuo encontrado."],
            ],
            [
                'ui',
                'sent_at',
                ["en" => "sent :date_time", "en-us" => "sent :date_time", 'fr-fr' => "Envoyé le :date_time", 'de-de' => "Gesendet am :date_time", 'es-es' => "Enviado el :date_time", 'it-it' => "Inviato il :date_time", 'nl-nl' => "Verzonden op :date_time", 'sv-se' => "Skickat :date_time", 'pt-pt' => "Enviado em :date_time"],
            ],
            [
                'ui',
                'received_at',
                ["en" => "received :date_time", "en-us" => "received :date_time", 'fr-fr' => "Reçu le :date_time", 'de-de' => "Empfangen am :date_time", 'es-es' => "Recibido el :date_time", 'it-it' => "Ricevuto il :date_time", 'nl-nl' => "Ontvangen op :date_time", 'sv-se' => "Mottaget :date_time", 'pt-pt' => "Recebido em :date_time"],
            ],
            [
                'ui',
                'send',
                ["en" => "Send", "en-us" => "Send", 'fr-fr' => "Envoyer", 'de-de' => "Senden", 'es-es' => "Enviar", 'it-it' => "Invia", 'nl-nl' => "Verzenden", 'sv-se' => "Skicka", 'pt-pt' => "Enviar"],
            ],
            [
                'ui',
                'type_a_message',
                ["en" => "Type a message", "en-us" => "Type a message", 'fr-fr' => "Tapez un message", 'de-de' => "Geben Sie eine Nachricht ein", 'es-es' => "Escribe un mensaje", 'it-it' => "Digita un messaggio", 'nl-nl' => "Typ een bericht", 'sv-se' => "Skriv ett meddelande", 'pt-pt' => "Digite uma mensagem"],
            ],
            [
                'mail',
                'message_received',
                ["en" => "You received a message!", "en-us" => "You received a message!", 'fr-fr' => "Vous avez reçu un message !", 'de-de' => "Sie haben eine Nachricht erhalten!", 'es-es' => "¡Has recibido un mensaje!", 'it-it' => "Hai ricevuto un messaggio!", 'nl-nl' => "Je hebt een bericht ontvangen!", 'sv-se' => "Du har fått ett meddelande!", 'pt-pt' => "Você recebeu uma mensagem!"],
            ],
            [
                'mail',
                'view_received',
                ["en" => "You received a view!", "en-us" => "You received a view!", 'fr-fr' => "Vous avez reçu une vue !", 'de-de' => "Sie haben eine Ansicht erhalten!", 'es-es' => "¡Has recibido una vista!", 'it-it' => "Hai ricevuto una visualizzazione!", 'nl-nl' => "Je hebt een weergave ontvangen!", 'sv-se' => "Du har fått en vy!", 'pt-pt' => "Você recebeu uma visualização!"],
            ],
            [
                'mail',
                'like_received',
                ["en" => "You received a like!", "en-us" => "You received a like!", 'fr-fr' => "Vous avez reçu un like !", 'de-de' => "Sie haben ein Like erhalten!", 'es-es' => "¡Has recibido un me gusta!", 'it-it' => "Hai ricevuto un mi piace!", 'nl-nl' => "Je hebt een like ontvangen!", 'sv-se' => "Du har fått en gilla!", 'pt-pt' => "Você recebeu um like!"],
            ],
            [
                'mail',
                'message_received_from',
                ["en" => "You received a new message from :sender", "en-us" => "You received a new message from :sender", 'fr-fr' => "Vous avez reçu un nouveau message de :sender", 'de-de' => "Sie haben eine neue Nachricht von :sender erhalten", 'es-es' => "Has recibido un nuevo mensaje de :sender", 'it-it' => "Hai ricevuto un nuovo messaggio da :sender", 'nl-nl' => "Je hebt een nieuw bericht ontvangen van :sender", 'sv-se' => "Du har fått ett nytt meddelande från :sender", 'pt-pt' => "Você recebeu uma nova mensagem de :sender"],
            ],
            [
                'mail',
                'view_received_from',
                ["en" => "You received a view from :sender", "en-us" => "You received a view from :sender", 'fr-fr' => "Vous avez reçu une vue de :sender", 'de-de' => "Sie haben eine Ansicht von :sender erhalten", 'es-es' => "Has recibido una vista de :sender", 'it-it' => "Hai ricevuto una visualizzazione da :sender", 'nl-nl' => "Je hebt een weergave ontvangen van :sender", 'sv-se' => "Du har fått en vy från :sender", 'pt-pt' => "Você recebeu uma visualização de :sender"],
            ],
            [
                'mail',
                'like_received_from',
                ["en" => "You received a like from :sender", "en-us" => "You received a like from :sender", 'fr-fr' => "Vous avez reçu un like de :sender", 'de-de' => "Sie haben ein Like von :sender erhalten", 'es-es' => "Has recibido un me gusta de :sender", 'it-it' => "Hai ricevuto un mi piace da :sender", 'nl-nl' => "Je hebt een like ontvangen van :sender", 'sv-se' => "Du har fått en gilla från :sender", 'pt-pt' => "Você recebeu um like de :sender"],
            ],
            [
                'mail',
                'did_you_know',
                ["en" => "Did you know?", "en-us" => "Did you know?", 'fr-fr' => "Le saviez-vous ?", 'de-de' => "Wussten Sie schon?", 'es-es' => "¿Sabías que?", 'it-it' => "Lo sapevi?", 'nl-nl' => "Wist je dat?", 'sv-se' => "Visste du det?", 'pt-pt' => "Você sabia?"],
            ],
            [
                'mail',
                'visit_daily',
                ["en" => "If you visit :website every day, you'll boost your chances of meeting someone!", "en-us" => "If you visit :website every day, you'll boost your chances of meeting someone!", 'fr-fr' => "Si vous visitez :website tous les jours, vous augmenterez vos chances de rencontrer quelqu'un !", 'de-de' => "Wenn Sie :website jeden Tag besuchen, erhöhen Sie Ihre Chancen, jemanden zu treffen!", 'es-es' => "¡Si visitas :website todos los días, aumentarás tus posibilidades de conocer a alguien!", 'it-it' => "Se visiti :website ogni giorno, aumenterai le tue possibilità di incontrare qualcuno!", 'nl-nl' => "Als je elke dag :website bezoekt, vergroot je je kansen om iemand te ontmoeten!", 'sv-se' => "Om du besöker :website varje dag ökar du dina chanser att träffa någon!", 'pt-pt' => "Se você visitar :website todos os dias, aumentará suas chances de conhecer alguém!"],
            ],
            [
                'mail',
                'sent_you_message',
                ["en" => ":sender sent you a message. :login to view your messages!", "en-us" => ":sender sent you a message. :login to view your messages!", 'fr-fr' => ":sender vous a envoyé un message. :login pour voir vos messages !", 'de-de' => ":sender hat Ihnen eine Nachricht gesendet. :login um Ihre Nachrichten zu sehen!", 'es-es' => ":sender te envió un mensaje. ¡:login para ver tus mensajes!", 'it-it' => ":sender ti ha inviato un messaggio. :login per visualizzare i tuoi messaggi!", 'nl-nl' => ":sender heeft je een bericht gestuurd. :login om je berichten te bekijken!", 'sv-se' => ":sender skickade dig ett meddelande. :login för att se dina meddelanden!", 'pt-pt' => ":sender enviou-lhe uma mensagem. :login para ver suas mensagens!"],
            ],
            [
                'mail',
                'sent_you_view',
                ["en" => ":sender has viewed your profile. :login to view their profile!", "en-us" => ":sender has viewed your profile. :login to view their profile!", 'fr-fr' => ":sender a consulté votre profil. :login pour voir son profil !", 'de-de' => ":sender hat Ihr Profil angesehen. :login um ihr Profil zu sehen!", 'es-es' => ":sender ha visto tu perfil. ¡:login para ver su perfil!", 'it-it' => ":sender ha visualizzato il tuo profilo. :login per visualizzare il loro profilo!", 'nl-nl' => ":sender heeft je profiel bekeken. :login om hun profiel te bekijken!", 'sv-se' => ":sender har tittat på din profil. :login för att se deras profil!", 'pt-pt' => ":sender visualizou seu perfil. :login para ver o perfil deles!"],
            ],
            [
                'mail',
                'sent_you_like',
                ["en" => ":sender has liked you. :login to return the favour!", "en-us" => ":sender has liked you. :login to return the favour!", 'fr-fr' => ":sender vous a aimé. :login pour rendre la pareille !", 'de-de' => ":sender hat dir gefallen. :login um den Gefallen zu erwidern!", 'es-es' => ":sender te ha gustado. ¡:login para devolver el favor!", 'it-it' => ":sender ti è piaciuto. :login per ricambiare il favore!", 'nl-nl' => ":sender vindt je leuk. :login om de gunst te beantwoorden!", 'sv-se' => ":sender gillade dig. :login för att återgälda tjänsten!", 'pt-pt' => ":sender gostou de você. :login para retribuir o favor!"],
            ],
            [
                'mail',
                'service_profile_message',
                ["en" => "This is a service email to inform you of our members’ interactions with your profile.", "en-us" => "This is a service email to inform you of our members’ interactions with your profile.", 'fr-fr' => "Ceci est un e-mail de service pour vous informer des interactions de nos membres avec votre profil.", 'de-de' => "Dies ist eine Service-E-Mail, um Sie über die Interaktionen unserer Mitglieder mit Ihrem Profil zu informieren.", 'es-es' => "Este es un correo electrónico de servicio para informarle sobre las interacciones de nuestros miembros con su perfil.", 'it-it' => "Questa è un'e-mail di servizio per informarti delle interazioni dei nostri membri con il tuo profilo.", 'nl-nl' => "Dit is een service-e-mail om u te informeren over de interacties van onze leden met uw profiel.", 'sv-se' => "Detta är ett servicemail för att informera dig om våra medlemmars interaktioner med din profil.", 'pt-pt' => "Este é um e-mail de serviço para informá-lo sobre as interações de nossos membros com seu perfil."],
            ],
            [
                'mail',
                'update_communication_preferences',
                ["en" => "To update your communication preferences, go to your account settings :here", "en-us" => "To update your communication preferences, go to your account settings :here", 'fr-fr' => "Pour mettre à jour vos préférences de communication, accédez aux paramètres de votre compte :here", 'de-de' => "Um Ihre Kommunikationspräferenzen zu aktualisieren, gehen Sie zu Ihren Kontoeinstellungen :here", 'es-es' => "Para actualizar sus preferencias de comunicación, vaya a la configuración de su cuenta :here", 'it-it' => "Per aggiornare le tue preferenze di comunicazione, vai alle impostazioni del tuo account :here", 'nl-nl' => "Ga naar uw accountinstellingen om uw communicatievoorkeuren bij te werken :here", 'sv-se' => "För att uppdatera dina kommunikationspreferenser, gå till dina kontoinställningar :here", 'pt-pt' => "Para atualizar suas preferências de comunicação, vá para as configurações da sua conta :here"],
            ],
            [
                'mail',
                'age_years',
                ["en" => ":age years", "en-us" => ":age years", 'fr-fr' => ":age ans", 'de-de' => ":age Jahre", 'es-es' => ":age años", 'it-it' => ":age anni", 'nl-nl' => ":age jaar", 'sv-se' => ":age år", 'pt-pt' => ":age anos"],
            ],
            [
                'mail',
                'hey_recipient',
                ["en" => "Hey :name", "en-us" => "Hey :name", 'fr-fr' => "Salut :name", 'de-de' => "Hallo :name", 'es-es' => "Hola :name", 'it-it' => "Ciao :name", 'nl-nl' => "Hoi :name", 'sv-se' => "Hej :name", 'pt-pt' => "Oi :name"],
            ],
            [
                'ui',
                'back_profile',
                ["en" => "Back to Profile", "en-us" => "Back to Profile", 'fr-fr' => "Retour au profil", 'de-de' => "Zurück zum Profil", 'es-es' => "Volver al perfil", 'it-it' => "Torna al profilo", 'nl-nl' => "Terug naar profiel", 'sv-se' => "Tillbaka till profil", 'pt-pt' => "Voltar ao perfil"],
            ],
            [
                'ui',
                'male',
                ["en" => "Men", "en-us" => "Men", 'fr-fr' => "Hommes", 'de-de' => "Männer", 'es-es' => "Hombres", 'it-it' => "Uomini", 'nl-nl' => "Mannen", 'sv-se' => "Män", 'pt-pt' => "Homens"],
            ],
            [
                'ui',
                'female',
                ["en" => "Women", "en-us" => "Women", 'fr-fr' => "Femmes", 'de-de' => "Frauen", 'es-es' => "Mujeres", 'it-it' => "Donne", 'nl-nl' => "Vrouwen", 'sv-se' => "Kvinnor", 'pt-pt' => "Mulheres"],
            ],
            [
                'ui',
                'select_sex',
                ["en" => "Select sex...", "en-us" => "Select sex...", 'fr-fr' => "Sélectionnez le sexe...", 'de-de' => "Geschlecht auswählen...", 'es-es' => "Seleccionar sexo...", 'it-it' => "Seleziona sesso...", 'nl-nl' => "Selecteer geslacht...", 'sv-se' => "Välj kön...", 'pt-pt' => "Selecione o sexo..."],
            ],
            [
                'notification',
                'liked',
                ["en" => "You liked :name", "en-us" => "You liked :name", 'fr-fr' => "Vous avez aimé :name", 'de-de' => "Du hast :name gefallen", 'es-es' => "Te gustó :name", 'it-it' => "Ti è piaciuto :name", 'nl-nl' => "Je vond :name leuk", 'sv-se' => "Du gillade :name", 'pt-pt' => "Você gostou de :name"],
            ],
            [
                'notification',
                'unliked',
                ["en" => "You unliked :name", "en-us" => "You unliked :name", 'fr-fr' => "Vous n'aimez plus :name", 'de-de' => "Du hast :name nicht mehr gefallen", 'es-es' => "Ya no te gusta :name", 'it-it' => "Non ti è più piaciuto :name", 'nl-nl' => "Je vond :name niet meer leuk", 'sv-se' => "Du ogillade :name", 'pt-pt' => "Você não gostou mais de :name"],
            ],
            [
                'ui',
                'unlike',
                ["en" => "Unlike", "en-us" => "Unlike", 'fr-fr' => "Annuler le like", 'de-de' => "Like abbrechen", 'es-es' => "Cancelar me gusta", 'it-it' => "Annulla mi piace", 'nl-nl' => "Like annuleren", 'sv-se' => "Avbryt gilla", 'pt-pt' => "Cancelar curtida"],
            ],
            [
                'ui',
                'block',
                ["en" => "Block", "en-us" => "Block", 'fr-fr' => "Bloquer", 'de-de' => "Blockieren", 'es-es' => "Bloquear", 'it-it' => "Blocca", 'nl-nl' => "Blokkeren", 'sv-se' => "Blockera", 'pt-pt' => "Bloquear"],
            ],
            [
                'ui',
                'un_block',
                ["en" => "Unblock", "en-us" => "Unblock", 'fr-fr' => "Annuler le blocage", 'de-de' => "Blockierung aufheben", 'es-es' => "Cancelar bloqueo", 'it-it' => "Annulla blocco", 'nl-nl' => "Blokkering annuleren", 'sv-se' => "Avbryt blockering", 'pt-pt' => "Cancelar bloqueio"],
            ],
            [
                'notification',
                'un_blocked',
                ["en" => "Unblocked :name", "en-us" => "Unblocked :name", 'fr-fr' => "Débloqué :name", 'de-de' => "Entblockt :name", 'es-es' => "Desbloqueado :name", 'it-it' => "Sbloccato :name", 'nl-nl' => "Gedeblokkeerd :name", 'sv-se' => "Avblockerat :name", 'pt-pt' => "Desbloqueado :name"],
            ],
            [
                'ui',
                'advanced_filters',
                ["en" => "Advanced Filters", "en-us" => "Advanced Filters", 'fr-fr' => "Filtres avancés", 'de-de' => "Erweiterte Filter", 'es-es' => "Filtros avanzados", 'it-it' => "Filtri avanzati", 'nl-nl' => "Geavanceerde filters", 'sv-se' => "Avancerade filter", 'pt-pt' => "Filtros avançados"],
            ],
            [
                'ui',
                'everyone',
                ["en" => "Everyone", "en-us" => "Everyone", 'fr-fr' => "Tout le monde", 'de-de' => "Jeder", 'es-es' => "Todos", 'it-it' => "Tutti", 'nl-nl' => "Iedereen", 'sv-se' => "Alla", 'pt-pt' => "Todos"],
            ],
            [
                'ui',
                'blog',
                ["en" => "Blog", "en-us" => "Blog", 'fr-fr' => "Bloguer", 'de-de' => "Blog", 'es-es' => "Blog", 'it-it' => "Blog", 'nl-nl' => "Bloggen", 'sv-se' => "Blogg", 'pt-pt' => "Blogue"],
            ],
            [
                'notification',
                'reported',
                ["en" => "Reported :name", "en-us" => "Reported :name", 'fr-fr' => "Signalé :name", 'de-de' => "Gemeldet :name", 'es-es' => "Reportado :name", 'it-it' => "Segnalato :name", 'nl-nl' => "Gerapporteerd :name", 'sv-se' => "Rapporterad :name", 'pt-pt' => "Denunciado :name"],
            ],
            [
                'notification',
                'blocked',
                ["en" => "Blocked :name", "en-us" => "Blocked :name", 'fr-fr' => "Bloqué :name", 'de-de' => "Blockiert :name", 'es-es' => "Bloqueado :name", 'it-it' => "Bloccato :name", 'nl-nl' => "Geblokkeerd :name", 'sv-se' => "Blockerad :name", 'pt-pt' => "Bloqueado :name"],
            ],
            [
                'ui',
                'report', //verb
                ["en" => "Report", "en-us" => "Report", 'fr-fr' => "Signaler", 'de-de' => "Melden", 'es-es' => "Reportar", 'it-it' => "Segnala", 'nl-nl' => "Rapporteren", 'sv-se' => "Rapportera", 'pt-pt' => "Denunciar"],
            ],
            [
                'user',
                'active',
                ["en" => "Active", "en-us" => "Active", 'fr-fr' => "Actif", 'de-de' => "Aktiv", 'es-es' => "Activo", 'it-it' => "Attivo", 'nl-nl' => "Actief", 'sv-se' => "Aktiv", 'pt-pt' => "Ativo"],
            ],
            [
                'user',
                'under review',
                ["en" => "Under review", "en-us" => "Under review", 'fr-fr' => "En cours d'examen", 'de-de' => "In Überprüfung", 'es-es' => "En revisión", 'it-it' => "In revisione", 'nl-nl' => "Onder beoordeling", 'sv-se' => "Under granskning", 'pt-pt' => "Em análise"],
            ],
            [
                'user',
                'reported',
                ["en" => "Reported", "en-us" => "Reported", 'fr-fr' => "Signalé", 'de-de' => "Gemeldet", 'es-es' => "Reportado", 'it-it' => "Segnalato", 'nl-nl' => "Gerapporteerd", 'sv-se' => "Rapporterad", 'pt-pt' => "Denunciado"],
            ],
            [
                'user',
                'banned',
                ["en" => "Banned", "en-us" => "Banned", 'fr-fr' => "Banni", 'de-de' => "Gesperrt", 'es-es' => "Prohibido", 'it-it' => "Bannato", 'nl-nl' => "Verbannen", 'sv-se' => "Bannad", 'pt-pt' => "Banido"],
            ],
            [
                'mail',
                'welcome_subject',
                ["en" => "️Welcome to :website!", "en-us" => "Welcome to :website!", 'fr-fr' => "Bienvenue sur :website !", 'de-de' => "Willkommen bei :website!", 'es-es' => "¡Bienvenido a :website!", 'it-it' => "Benvenuto su :website!", 'nl-nl' => "Welkom bij :website!", 'sv-se' => "Välkommen till :website!", 'pt-pt' => "Bem-vindo ao :website!"],
            ],
            [
                'mail',
                'registration_thanks',
                ["en" => "Thanks for signing up!", "en-us" => "Thanks for signing up!", 'fr-fr' => "Merci de vous être inscrit !", 'de-de' => "Danke für Ihre Anmeldung!", 'es-es' => "¡Gracias por registrarte!", 'it-it' => "Grazie per esserti iscritto!", 'nl-nl' => "Bedankt voor je aanmelding!", 'sv-se' => "Tack för att du registrerade dig!", 'pt-pt' => "Obrigado por se inscrever!"],
            ],
            [
                'mail',
                'registration_welcome',
                ["en" => "Welcome :name ", "en-us" => "Welcome :name ", 'fr-fr' => "Bienvenue :name ", 'de-de' => "Willkommen :name ", 'es-es' => "Bienvenido :name ", 'it-it' => "Benvenuto :name ", 'nl-nl' => "Welkom :name ", 'sv-se' => "Välkommen :name ", 'pt-pt' => "Bem-vindo :name "],
            ],
            [
                'mail',
                'registration_welcome_sub',
                ["en" => ", Now the fun begins!", "en-us" => ", Now the fun begins!", 'fr-fr' => ", que le plaisir commence !", 'de-de' => ", jetzt beginnt der Spaß!", 'es-es' => ", ¡que comience la diversión!", 'it-it' => ", ora inizia il divertimento!", 'nl-nl' => ", nu begint het plezier!", 'sv-se' => ", nu börjar det roliga!", 'pt-pt' => ", agora começa a diversão!"],
            ],
            [
                'mail',
                'registration_login',
                ["en" => ":login today to find your match!", "en-us" => ":login today to find your match!", 'fr-fr' => ":login aujourd'hui pour trouver votre match !", 'de-de' => ":login heute, um Ihr Match zu finden!", 'es-es' => "¡:login hoy para encontrar tu pareja!", 'it-it' => ":login oggi per trovare la tua anima gemella!", 'nl-nl' => ":login vandaag om je match te vinden!", 'sv-se' => ":login idag för att hitta din match!", 'pt-pt' => ":login hoje para encontrar sua combinação!"],
            ],
            [
                'mail',
                'registration_wish_you',
                ["en" => "We wish you the very best with your search.", "en-us" => "We wish you the very best with your search.", 'fr-fr' => "Nous vous souhaitons le meilleur dans votre recherche.", 'de-de' => "Wir wünschen Ihnen viel Erfolg bei Ihrer Suche.", 'es-es' => "Le deseamos lo mejor en su búsqueda.", 'it-it' => "Ti auguriamo il meglio per la tua ricerca.", 'nl-nl' => "We wensen je het allerbeste met je zoektocht.", 'sv-se' => "Vi önskar dig all lycka med din sökning.", 'pt-pt' => "Desejamos a você o melhor em sua busca."],
            ],
            [
                'mail',
                'account_deleted_subject',
                ["en" => "Your :website account has been deleted.", "en-us" => "Your :website account has been deleted.", 'fr-fr' => "Votre compte :website a été supprimé.", 'de-de' => "Ihr :website-Konto wurde gelöscht.", 'es-es' => "Su cuenta de :website ha sido eliminada.", 'it-it' => "Il tuo account :website è stato eliminato.", 'nl-nl' => "Uw :website-account is verwijderd.", 'sv-se' => "Ditt :website-konto har raderats.", 'pt-pt' => "Sua conta :website foi excluída."],
            ],
            [
                'mail',
                'account_deleted_heading',
                ["en" => "Account deleted.", "en-us" => "Account deleted.", 'fr-fr' => "Compte supprimé.", 'de-de' => "Konto gelöscht.", 'es-es' => "Cuenta eliminada.", 'it-it' => "Account eliminato.", 'nl-nl' => "Account verwijderd.", 'sv-se' => "Konto raderat.", 'pt-pt' => "Conta excluída."],
            ],
            [
                'mail',
                'account_deleted_footer',
                ["en" => "As per our terms and conditions and in-line with the Data Protection Act 2018 and GDPR we have permanently deleted all your data from the :website website and app.", "en-us" => "As per our terms and conditions and in-line with the Data Protection Act 2018 and GDPR we have permanently deleted all your data from the :website website and app.", 'fr-fr' => "Conformément à nos termes et conditions et en ligne avec la Data Protection Act 2018 et le RGPD, nous avons supprimé définitivement toutes vos données du site Web et de l'application :website.", 'de-de' => "Gemäß unseren Geschäftsbedingungen und in Übereinstimmung mit dem Data Protection Act 2018 und der DSGVO haben wir alle Ihre Daten von der :website-Website und -App dauerhaft gelöscht.", 'es-es' => "De acuerdo con nuestros términos y condiciones y en línea con la Ley de Protección de Datos de 2018 y el GDPR, hemos eliminado permanentemente todos sus datos del sitio web y la aplicación :website.", 'it-it' => "In conformità con i nostri termini e condizioni e in linea con il Data Protection Act 2018 e il GDPR, abbiamo eliminato definitivamente tutti i tuoi dati dal sito web e dall'app :website.", 'nl-nl' => "Conform onze algemene voorwaarden en in overeenstemming met de Data Protection Act 2018 en GDPR hebben we al uw gegevens permanent verwijderd van de :website-website en -app.", 'sv-se' => "Enligt våra villkor och i linje med Data Protection Act 2018 och GDPR har vi permanent raderat all din data från :website-webbplatsen och appen.", 'pt-pt' => "De acordo com nossos termos e condições e em conformidade com a Lei de Proteção de Dados de 2018 e o GDPR, excluímos permanentemente todos os seus dados do site e do aplicativo :website."],
            ],
            [
                'mail',
                'account_deleted_message',
                ["en" => "Dear :name, as requested your account has been permanently deleted.", "en-us" => "Dear :name, as requested your account has been permanently deleted.", 'fr-fr' => "Cher :name, comme demandé, votre compte a été définitivement supprimé.", 'de-de' => "Sehr geehrter :name, auf Ihren Wunsch hin wurde Ihr Konto dauerhaft gelöscht.", 'es-es' => "Estimado :name, según lo solicitado, su cuenta ha sido eliminada permanentemente.", 'it-it' => "Caro :name, come richiesto il tuo account è stato eliminato definitivamente.", 'nl-nl' => "Beste :name, op verzoek is uw account permanent verwijderd.", 'sv-se' => "Kära :name, som begärt har ditt konto raderats permanent.", 'pt-pt' => "Caro :name, conforme solicitado, sua conta foi excluída permanentemente."],
            ],
            [
                'ui',
                'already_registered',
                ["en" => "Already registered?", "en-us" => "Already registered?", 'fr-fr' => "Déjà inscrit ?", 'de-de' => "Bereits registriert?", 'es-es' => "¿Ya estás registrado?", 'it-it' => "Già registrato?", 'nl-nl' => "Al geregistreerd?", 'sv-se' => "Redan registrerad?", 'pt-pt' => "Já registrado?"],
            ],
            [
                'ui',
                'first_name',
                ["en" => "First name", "en-us" => "First name", 'fr-fr' => "Prénom", 'de-de' => "Vorname", 'es-es' => "Nombre", 'it-it' => "Nome", 'nl-nl' => "Voornaam", 'sv-se' => "Förnamn", 'pt-pt' => "Nome"],
            ],
            [
                'ui',
                'last_name',
                ["en" => "Last name", "en-us" => "Last name", 'fr-fr' => "Nom de famille", 'de-de' => "Nachname", 'es-es' => "Apellido", 'it-it' => "Cognome", 'nl-nl' => "Achternaam", 'sv-se' => "Efternamn", 'pt-pt' => "Sobrenome"],
            ],
            [
                'ui',
                'dob',
                ["en" => "Date of birth", "en-us" => "Date of birth", 'fr-fr' => "Date de naissance", 'de-de' => "Geburtsdatum", 'es-es' => "Fecha de nacimiento", 'it-it' => "Data di nascita", 'nl-nl' => "Geboortedatum", 'sv-se' => "Födelsedatum", 'pt-pt' => "Data de nascimento"],
            ],
            [
                'ui',
                'confirm_password',
                ["en" => "Confirm Password", "en-us" => "Confirm Password", 'fr-fr' => "Confirmer le mot de passe", 'de-de' => "Passwort bestätigen", 'es-es' => "Confirmar contraseña", 'it-it' => "Conferma password", 'nl-nl' => "Bevestig wachtwoord", 'sv-se' => "Bekräfta lösenord", 'pt-pt' => "Confirmar senha"],
            ],
            [
                'ui',
                'new_views',
                ["en" => "You have :number new views.", "en-us" => "You have :number new views.", 'fr-fr' => "Vous avez :number nouvelles vues.", 'de-de' => "Sie haben :number neue Ansichten.", 'es-es' => "Tienes :number nuevas vistas.", 'it-it' => "Hai :number nuove visualizzazioni.", 'nl-nl' => "Je hebt :number nieuwe weergaven.", 'sv-se' => "Du har :number nya visningar.", 'pt-pt' => "Você tem :number novas visualizações."],
            ],
            [
                'ui',
                'new_likes',
                ["en" => "You have :number new likes.", "en-us" => "You have :number new likes.", 'fr-fr' => "Vous avez :number nouveaux likes.", 'de-de' => "Sie haben :number neue Likes.", 'es-es' => "Tienes :number nuevos me gusta.", 'it-it' => "Hai :number nuovi mi piace.", 'nl-nl' => "Je hebt :number nieuwe likes.", 'sv-se' => "Du har :number nya gilla.", 'pt-pt' => "Você tem :number novos likes."],
            ],
            [
                'ui',
                'members_blocked',
                ["en" => "Members Who I Have Blocked", "en-us" => "Members Who I Have Blocked", 'fr-fr' => "Membres que j'ai bloqués", 'de-de' => "Mitglieder, die ich blockiert habe", 'es-es' => "Miembros que he bloqueado", 'it-it' => "Membri che ho bloccato", 'nl-nl' => "Leden die ik heb geblokkeerd", 'sv-se' => "Medlemmar som jag har blockerat", 'pt-pt' => "Membros que eu bloqueei"],
            ],
            [
                'ui',
                'report_member',
                ["en" => "Report member", "en-us" => "Report member", 'fr-fr' => "Signaler un membre", 'de-de' => "Mitglied melden", 'es-es' => "Reportar miembro", 'it-it' => "Segnala membro", 'nl-nl' => "Lid rapporteren", 'sv-se' => "Rapportera medlem", 'pt-pt' => "Denunciar membro"],
            ],
            [
                'ui',
                'report_choose_reason',
                ["en" => "Please choose a reason for reporting :name. Don't worry, we won't tell them.", "en-us" => "Please choose a reason for reporting :name. Don't worry, we won't tell them.", 'fr-fr' => "Veuillez choisir une raison pour signaler :name. Ne vous inquiétez pas, nous ne leur dirons pas.", 'de-de' => "Bitte wählen Sie einen Grund für die Meldung von :name. Keine Sorge, wir werden es ihnen nicht sagen.", 'es-es' => "Por favor, elija una razón para reportar a :name. No te preocupes, no se lo diremos.", 'it-it' => "Si prega di scegliere un motivo per segnalare :name. Non preoccuparti, non lo diremo a loro.", 'nl-nl' => "Kies een reden om :name te rapporteren. Maak je geen zorgen, we zullen het ze niet vertellen.", 'sv-se' => "Vänligen välj en anledning till att rapportera :name. Oroa dig inte, vi kommer inte att berätta för dem.", 'pt-pt' => "Por favor, escolha um motivo para denunciar :name. Não se preocupe, não vamos contar a eles."],
            ],
            [
                'ui',
                'cancel',
                ["en" => "Cancel", "en-us" => "Cancel", 'fr-fr' => "Annuler", 'de-de' => "Abbrechen", 'es-es' => "Cancelar", 'it-it' => "Annulla", 'nl-nl' => "Annuleren", 'sv-se' => "Avbryt", 'pt-pt' => "Cancelar"],
            ],
            [
                'ui',
                'blocked_when',
                ["en" => "Blocked :name on :date", "en-us" => "Blocked :name on :date", 'fr-fr' => "Bloqué :name le :date", 'de-de' => "Blockiert :name am :date", 'es-es' => "Bloqueado :name el :date", 'it-it' => "Bloccato :name il :date", 'nl-nl' => "Geblokkeerd :name op :date", 'sv-se' => "Blockerat :name den :date", 'pt-pt' => "Bloqueado :name em :date"],
            ],
            [
                'ui',
                'no_views',
                ["en" => "No one has viewed your profile yet.", "en-us" => "No one has viewed your profile yet.", 'fr-fr' => "Personne n'a encore consulté votre profil.", 'de-de' => "Niemand hat Ihr Profil bisher angesehen.", 'es-es' => "Nadie ha visto tu perfil todavía.", 'it-it' => "Nessuno ha ancora visualizzato il tuo profilo.", 'nl-nl' => "Niemand heeft je profiel nog bekeken.", 'sv-se' => "Ingen har tittat på din profil än.", 'pt-pt' => "Ninguém visualizou seu perfil ainda."],
            ],
            [
                'ui',
                'members_viewed_me',
                ["en" => "Members Who Viewed Me", "en-us" => "Members Who Viewed Me", 'fr-fr' => "Membres qui m'ont vu", 'de-de' => "Mitglieder, die mich angesehen haben", 'es-es' => "Miembros que me vieron", 'it-it' => "Membri che mi hanno visto", 'nl-nl' => "Leden die mij hebben bekeken", 'sv-se' => "Medlemmar som tittade på mig", 'pt-pt' => "Membros que me viram"],
            ],
            [
                'ui',
                'viewed_when',
                ["en" => "Viewed your profile on :date", "en-us" => "Viewed your profile on :date", 'fr-fr' => "Consulté votre profil le :date", 'de-de' => "Ihr Profil am :date angesehen", 'es-es' => "Vio tu perfil el :date", 'it-it' => "Ha visualizzato il tuo profilo il :date", 'nl-nl' => "Heeft je profiel bekeken op :date", 'sv-se' => "Tittade på din profil den :date", 'pt-pt' => "Visualizou seu perfil em :date"],
            ],
            [
                'ui',
                'liked_when',
                ["en" => "Liked you on :date", "en-us" => "Liked you on :date", 'fr-fr' => "Aimé vous le :date", 'de-de' => "Hat dir am :date gefallen", 'es-es' => "Te gustó el :date", 'it-it' => "Ti è piaciuto il :date", 'nl-nl' => "Vond je leuk op :date", 'sv-se' => "Gillade dig den :date", 'pt-pt' => "Gostou de você em :date"],
            ],
            [
                'ui',
                'you_liked_when',
                ["en" => "You liked on :date", "en-us" => "You liked on :date", 'fr-fr' => "Vous avez aimé le :date", 'de-de' => "Du hast am :date gefallen", 'es-es' => "Te gustó el :date", 'it-it' => "Ti è piaciuto il :date", 'nl-nl' => "Je vond het leuk op :date", 'sv-se' => "Du gillade den :date", 'pt-pt' => "Você gostou em :date"],
            ],
            [
                'ui',
                'no_one_liked',
                ["en" => "No one has liked your profile yet.", "en-us" => "No one has liked your profile yet.", 'fr-fr' => "Personne n'a encore aimé votre profil.", 'de-de' => "Niemand hat Ihr Profil bisher gemocht.", 'es-es' => "Nadie ha gustado tu perfil todavía.", 'it-it' => "Nessuno ha ancora apprezzato il tuo profilo.", 'nl-nl' => "Niemand heeft je profiel nog leuk gevonden.", 'sv-se' => "Ingen har gillat din profil än.", 'pt-pt' => "Ninguém gostou do seu perfil ainda."],
            ],
            [
                'ui',
                'no_likes',
                ["en" => "No likes yet.", "en-us" => "No likes yet.", 'fr-fr' => "Pas encore de likes.", 'de-de' => "Noch keine Likes.", 'es-es' => "Aún no hay me gusta.", 'it-it' => "Nessun mi piace ancora.", 'nl-nl' => "Nog geen likes.", 'sv-se' => "Inga gilla än.", 'pt-pt' => "Ainda sem curtidas."],
            ],
            [
                'ui',
                'no_messages',
                ["en" => "No messages.", "en-us" => "No messages.", 'fr-fr' => "Pas de messages.", 'de-de' => "Keine Nachrichten.", 'es-es' => "No hay mensajes.", 'it-it' => "Nessun messaggio.", 'nl-nl' => "Geen berichten.", 'sv-se' => "Inga meddelanden.", 'pt-pt' => "Sem mensagens."],
            ],
            [
                'ui',
                'miles',
                ["en" => ":number miles", "en-us" => ":number miles", 'fr-fr' => ":number miles", 'de-de' => ":number Meilen", 'es-es' => ":number millas", 'it-it' => ":number miglia", 'nl-nl' => ":number mijlen", 'sv-se' => ":number miles", 'pt-pt' => ":number milhas."],
            ],
            [
                'ui',
                'km',
                ["en" => ":number km", "en-us" => ":number km", 'fr-fr' => ":number km", 'de-de' => ":number km", 'es-es' => ":number km", 'it-it' => ":number km", 'nl-nl' => ":number km", 'sv-se' => ":number km", 'pt-pt' => ":number km"],
            ],
            [
                'ui',
                'less_than_miles',
                ["en" => "< 5 miles", "en-us" => "< 5 miles", 'fr-fr' => "< 5 miles", 'de-de' => "< 5 Meilen", 'es-es' => "< 5 millas", 'it-it' => "< 5 miglia", 'nl-nl' => "< 5 mijlen", 'sv-se' => "< 5 miles", 'pt-pt' => "< 5 milhas."],
            ],
            [
                'ui',
                'less_than_km',
                ["en" => "< 5 km", "en-us" => "< 5 km", 'fr-fr' => "< 5 km", 'de-de' => "< 5 km", 'es-es' => "< 5 km", 'it-it' => "< 5 km", 'nl-nl' => "< 5 km", 'sv-se' => "< 5 km", 'pt-pt' => "< 5 km"],
            ],
            [
                'ui',
                'no_profiles',
                ["en" => "No profiles found.", "en-us" => "No profiles found.", 'fr-fr' => "Aucun profil trouvé.", 'de-de' => "Keine Profile gefunden.", 'es-es' => "No se encontraron perfiles.", 'it-it' => "Nessun profilo trovato.", 'nl-nl' => "Geen profielen gevonden.", 'sv-se' => "Inga profiler hittades.", 'pt-pt' => "Nenhum perfil encontrado."],
            ],
            [
                'ui',
                'loading_profiles',
                ["en" => "Loading more profiles…", "en-us" => "Loading more profiles…", 'fr-fr' => "Chargement de plus de profils…", 'de-de' => "Lade mehr Profile…", 'es-es' => "Cargando más perfiles…", 'it-it' => "Caricamento di altri profili…", 'nl-nl' => "Meer profielen laden…", 'sv-se' => "Laddar fler profiler…", 'pt-pt' => "Carregando mais perfis…"],
            ],
            [
                'ui',
                'option_match',
                ["en" => "Option Match", "en-us" => "Option Match", 'fr-fr' => "Option Match", 'de-de' => "Option Match", 'es-es' => "Opción Match", 'it-it' => "Opzione Match", 'nl-nl' => "Optie Match", 'sv-se' => "Alternativ Match", 'pt-pt' => "Opção Match"],
            ],
            [
                'ui',
                'online',
                ["en" => "Online", "en-us" => "Online", 'fr-fr' => "En ligne", 'de-de' => "Online", 'es-es' => "En línea", 'it-it' => "Online", 'nl-nl' => "Online", 'sv-se' => "Online", 'pt-pt' => "Online"],
            ],
            [
                'ui',
                'verified_profile',
                ["en" => "Verified Profile", "en-us" => "Verified Profile", 'fr-fr' => "Profil vérifié", 'de-de' => "Verifiziertes Profil", 'es-es' => "Perfil verificado", 'it-it' => "Profilo verificato", 'nl-nl' => "Geverifieerd profiel", 'sv-se' => "Verifierad profil", 'pt-pt' => "Perfil verificado"],
            ],
            [
                'ui',
                'height_filter',
                ["en" => "Height", "en-us" => "Height", 'fr-fr' => "Taille", 'de-de' => "Größe", 'es-es' => "Altura", 'it-it' => "Altezza", 'nl-nl' => "Lengte", 'sv-se' => "Längd", 'pt-pt' => "Altura"],
            ],
            [
                'ui',
                'remove_likes',
                ["en" => "Remove from likes", "en-us" => "Remove from likes", 'fr-fr' => "Taille", 'de-de' => "Größe", 'es-es' => "Altura", 'it-it' => "Altezza", 'nl-nl' => "Lengte", 'sv-se' => "Längd", 'pt-pt' => "Altura"],
            ],
            [
                'ui',
                'add_likes',
                ["en" => "Add to likes", "en-us" => "Add to likes", 'fr-fr' => "Ajouter aux likes", 'de-de' => "Zu Likes hinzufügen", 'es-es' => "Agregar a los me gusta", 'it-it' => "Aggiungi ai mi piace", 'nl-nl' => "Toevoegen aan likes", 'sv-se' => "Lägg till i gilla", 'pt-pt' => "Adicionar aos likes"],
            ],
            [
                'ui',
                'send_message',
                ["en" => "Send message", "en-us" => "Send message", 'fr-fr' => "Envoyer un message", 'de-de' => "Nachricht senden", 'es-es' => "Enviar mensaje", 'it-it' => "Invia messaggio", 'nl-nl' => "Bericht verzenden", 'sv-se' => "Skicka meddelande", 'pt-pt' => "Enviar mensagem"],
            ],
            [
                'ui',
                'reset',
                ["en" => "Reset", "en-us" => "Reset", 'fr-fr' => "Réinitialiser", 'de-de' => "Zurücksetzen", 'es-es' => "Reiniciar", 'it-it' => "Reimpostare", 'nl-nl' => "Resetten", 'sv-se' => "Återställ", 'pt-pt' => "Redefinir"],
            ],
            [
                'ui',
                'apply',
                ["en" => "Apply", "en-us" => "Apply", 'fr-fr' => "Appliquer", 'de-de' => "Anwenden", 'es-es' => "Aplicar", 'it-it' => "Applicare", 'nl-nl' => "Toepassen", 'sv-se' => "Tillämpa", 'pt-pt' => "Aplicar"],
            ],
            [
                'ui',
                'unlock_filters',
                ["en" => "Unlock Advanced Filters", "en-us" => "Unlock Advanced Filters", 'fr-fr' => "Débloquer les filtres avancés", 'de-de' => "Erweiterte Filter freischalten", 'es-es' => "Desbloquear filtros avanzados", 'it-it' => "Sblocca filtri avanzati", 'nl-nl' => "Geavanceerde filters ontgrendelen", 'sv-se' => "Lås upp avancerade filter", 'pt-pt' => "Desbloquear filtros avançados"],
            ],
            [
                'ui',
                'notes',
                ["en" => "Notes...", "en-us" => "Notes...", 'fr-fr' => "Notes...", 'de-de' => "Notizen...", 'es-es' => "Notas...", 'it-it' => "Note...", 'nl-nl' => "Notities...", 'sv-se' => "Anteckningar...", 'pt-pt' => "Notas..."],
            ],
            [
                'ui',
                'report_reason',
                ["en" => "Report Reason", "en-us" => "Report Reason", 'fr-fr' => "Raison du rapport", 'de-de' => "Meldegrund", 'es-es' => "Motivo del informe", 'it-it' => "Motivo della segnalazione", 'nl-nl' => "Rapporteer reden", 'sv-se' => "Rapportera anledning", 'pt-pt' => "Motivo do relatório"],
            ],
            [
                'ui',
                'subscription',
                ["en" => "Subscription", "en-us" => "Subscription", 'fr-fr' => "Abonnement", 'de-de' => "Abonnement", 'es-es' => "Suscripción", 'it-it' => "Abbonamento", 'nl-nl' => "Abonnement", 'sv-se' => "Prenumeration", 'pt-pt' => "Assinatura"],
            ],
            [
                'ui',
                'saved',
                ["en" => "Saved.", "en-us" => "Saved.", 'fr-fr' => "Enregistré.", 'de-de' => "Gespeichert.", 'es-es' => "Guardado.", 'it-it' => "Salvato.", 'nl-nl' => "Opgeslagen.", 'sv-se' => "Sparad.", 'pt-pt' => "Salvo."],
            ],
            [
                'ui',
                'account_information',
                ["en" => "Account Information", "en-us" => "Account Information", 'fr-fr' => "Informations du compte", 'de-de' => "Kontoinformationen", 'es-es' => "Información de la cuenta", 'it-it' => "Informazioni sull'account", 'nl-nl' => "Accountinformatie", 'sv-se' => "Kontoinformation", 'pt-pt' => "Informações da conta"],
            ],
            [
                'ui',
                'account_information_update',
                ["en" => "Update your account's information and email address.", "en-us" => "Update your account's information and email address.", 'fr-fr' => "Mettez à jour les informations et l'adresse e-mail de votre compte.", 'de-de' => "Aktualisieren Sie die Informationen und E-Mail-Adresse Ihres Kontos.", 'es-es' => "Actualiza la información y la dirección de correo electrónico de tu cuenta.", 'it-it' => "Aggiorna le informazioni e l'indirizzo email del tuo account.", 'nl-nl' => "Werk de informatie en het e-mailadres van uw account bij.", 'sv-se' => "Uppdatera ditt kontos information och e-postadress.", 'pt-pt' => "Atualize as informações e o endereço de e-mail da sua conta."],
            ],
            [
                'notification',
                'successfully_verified',
                ["en" => "Successfully Verified!", "en-us" => "Successfully Verified!", 'fr-fr' => "Vérifié avec succès !", 'de-de' => "Erfolgreich verifiziert!", 'es-es' => "¡Verificado con éxito!", 'it-it' => "Verificato con successo!", 'nl-nl' => "Succesvol geverifieerd!", 'sv-se' => "Lyckades verifieras!", 'pt-pt' => "Verificado com sucesso!"],
            ],
            [
                'notification',
                'successfully_subscribed',
                ["en" => "Successfully Subscribed!", "en-us" => "Successfully Subscribed!", 'fr-fr' => "Abonné avec succès !", 'de-de' => "Erfolgreich abonniert!", 'es-es' => "¡Suscripción exitosa!", 'it-it' => "Iscritto con successo!", 'nl-nl' => "Succesvol geabonneerd!", 'sv-se' => "Prenumerationen lyckades!", 'pt-pt' => "Inscrito com sucesso!"],
            ],
            [
                'ui',
                'complete_subscription',
                ["en" => "Complete subscription and account verification.", "en-us" => "Complete subscription and account verification.", 'fr-fr' => "Complétez l'abonnement et la vérification du compte.", 'de-de' => "Abonnement und Kontoverifizierung abschließen.", 'es-es' => "Complete la suscripción y la verificación de la cuenta.", 'it-it' => "Completa l'abbonamento e la verifica dell'account.", 'nl-nl' => "Voltooi abonnement en accountverificatie.", 'sv-se' => "Slutför prenumeration och kontoverifiering.", 'pt-pt' => "Complete a assinatura e a verificação da conta."],
            ],
            [
                'ui',
                'live_system_stripe',
                ["en" => "In a live system these would be typically hooked up to Stripe.", "en-us" => "In a live system these would be typically hooked up to Stripe.", 'fr-fr' => "Dans un système en direct, ceux-ci seraient généralement connectés à Stripe.", 'de-de' => "In einem Live-System wären diese typischerweise mit Stripe verbunden.", 'es-es' => "En un sistema en vivo, estos generalmente estarían conectados a Stripe.", 'it-it' => "In un sistema live, questi sarebbero tipicamente collegati a Stripe.", 'nl-nl' => "In een live systeem zouden deze typisch worden aangesloten op Stripe.", 'sv-se' => "I ett live-system skulle dessa vanligtvis kopplas till Stripe.", 'pt-pt' => "Em um sistema ao vivo, estes normalmente seriam conectados ao Stripe."],
            ],
            [
                'ui',
                'you_subscribed',
                ["en" => "You are subscribed.", "en-us" => "You are subscribed.", 'fr-fr' => "Vous êtes abonné.", 'de-de' => "Sie sind abonniert.", 'es-es' => "Estás suscrito.", 'it-it' => "Sei iscritto.", 'nl-nl' => "Je bent geabonneerd.", 'sv-se' => "Du är prenumerant.", 'pt-pt' => "Você está inscrito."],
            ],
            [
                'ui',
                'you_verified',
                ["en" => "You are verified.", "en-us" => "You are verified.", 'fr-fr' => "Vous êtes vérifié.", 'de-de' => "Sie sind verifiziert.", 'es-es' => "Estás verificado.", 'it-it' => "Sei verificato.", 'nl-nl' => "Je bent geverifieerd.", 'sv-se' => "Du är verifierad.", 'pt-pt' => "Você está verificado."],
            ],
            [
                'ui',
                'subscribe',
                ["en" => "Subscribe", "en-us" => "Subscribe", 'fr-fr' => "S'abonner", 'de-de' => "Abonnieren", 'es-es' => "Suscribirse", 'it-it' => "Iscriviti", 'nl-nl' => "Abonneren", 'sv-se' => "Prenumerera", 'pt-pt' => "Inscrever-se"],
            ],
            [
                'ui',
                'verify',
                ["en" => "Verify", "en-us" => "Verify", 'fr-fr' => "Vérifier", 'de-de' => "Verifizieren", 'es-es' => "Verificar", 'it-it' => "Verifica", 'nl-nl' => "Verifiëren", 'sv-se' => "Verifiera", 'pt-pt' => "Verificar"],
            ],
            [
                'ui',
                'update_password',
                ["en" => "Update Password", "en-us" => "Update Password", 'fr-fr' => "Mettre à jour le mot de passe", 'de-de' => "Passwort aktualisieren", 'es-es' => "Actualizar la contraseña", 'it-it' => "Aggiorna password", 'nl-nl' => "Wachtwoord bijwerken", 'sv-se' => "Uppdatera lösenord", 'pt-pt' => "Atualizar senha"],
            ],
            [
                'ui',
                'ensure_password',
                ["en" => "Ensure your account is using a long, random password to stay secure.", "en-us" => "Ensure your account is using a long, random password to stay secure.", 'fr-fr' => "Assurez-vous que votre compte utilise un mot de passe long et aléatoire pour rester sécurisé.", 'de-de' => "Stellen Sie sicher, dass Ihr Konto ein langes, zufälliges Passwort verwendet, um sicher zu bleiben.", 'es-es' => "Asegúrese de que su cuenta esté utilizando una contraseña larga y aleatoria para mantenerse segura.", 'it-it' => "Assicurati che il tuo account utilizzi una password lunga e casuale per rimanere sicuro.", 'nl-nl' => "Zorg ervoor dat uw account een lang, willekeurig wachtwoord gebruikt om veilig te blijven.", 'sv-se' => "Se till att ditt konto använder ett långt, slumpmässigt lösenord för att hålla det säkert.", 'pt-pt' => "Certifique-se de que sua conta está usando uma senha longa e aleatória para se manter segura."],
            ],
            [
                'ui',
                'current_password',
                ["en" => "Current Password", "en-us" => "Current Password", 'fr-fr' => "Mot de passe actuel", 'de-de' => "Aktuelles Passwort", 'es-es' => "Contraseña actual", 'it-it' => "Password attuale", 'nl-nl' => "Huidig wachtwoord", 'sv-se' => "Nuvarande lösenord", 'pt-pt' => "Senha atual"],
            ],
            [
                'ui',
                'new_password',
                ["en" => "New Password", "en-us" => "New Password", 'fr-fr' => "Nouveau mot de passe", 'de-de' => "Neues Passwort", 'es-es' => "Nueva contraseña", 'it-it' => "Nuova password", 'nl-nl' => "Nieuw wachtwoord", 'sv-se' => "Nytt lösenord", 'pt-pt' => "Nova senha"],
            ],
            [
                'ui',
                'confirm_password',
                ["en" => "Confirm Password", "en-us" => "Confirm Password", 'fr-fr' => "Confirmer le mot de passe", 'de-de' => "Passwort bestätigen", 'es-es' => "Confirmar contraseña", 'it-it' => "Conferma password", 'nl-nl' => "Bevestig wachtwoord", 'sv-se' => "Bekräfta lösenord", 'pt-pt' => "Confirmar senha"],
            ],
            [
                'ui',
                'delete_account',
                ["en" => "Delete Account", "en-us" => "Delete Account", 'fr-fr' => "Supprimer le compte", 'de-de' => "Konto löschen", 'es-es' => "Eliminar cuenta", 'it-it' => "Elimina account", 'nl-nl' => "Account verwijderen", 'sv-se' => "Radera konto", 'pt-pt' => "Excluir conta"],
            ],
            [
                'ui',
                'delete_account_message',
                ["en" => "Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.", "en-us" => "Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.", 'fr-fr' => "Une fois votre compte supprimé, toutes ses ressources et données seront définitivement supprimées. Avant de supprimer votre compte, veuillez télécharger toutes les données ou informations que vous souhaitez conserver.", 'de-de' => "Sobald Ihr Konto gelöscht ist, werden alle seine Ressourcen und Daten dauerhaft gelöscht. Bitte laden Sie alle Daten oder Informationen herunter, die Sie behalten möchten, bevor Sie Ihr Konto löschen.", 'es-es' => "Una vez que su cuenta sea eliminada, todos sus recursos y datos serán eliminados permanentemente. Antes de eliminar su cuenta, descargue cualquier dato o información que desee conservar.", 'it-it' => "Una volta eliminato il tuo account, tutte le sue risorse e i suoi dati verranno eliminati in modo permanente. Prima di eliminare il tuo account, scarica tutti i dati o le informazioni che desideri conservare.", 'nl-nl' => "Zodra uw account is verwijderd, worden alle bronnen en gegevens ervan permanent verwijderd. Download alle gegevens of informatie die u wilt behouden voordat u uw account verwijdert.", 'sv-se' => "När ditt konto har raderats kommer alla dess resurser och data att raderas permanent. Innan du raderar ditt konto, ladda ner all data eller information som du vill behålla.", 'pt-pt' => "Depois que sua conta for excluída, todos os seus recursos e dados serão excluídos permanentemente. Antes de excluir sua conta, baixe quaisquer dados ou informações que você deseja reter."],
            ],
            [
                'ui',
                'confirm_delete',
                ["en" => "Are you sure you want to delete your account?", "en-us" => "Are you sure you want to delete your account?", 'fr-fr' => "Êtes-vous sûr de vouloir supprimer votre compte ?", 'de-de' => "Sind Sie sicher, dass Sie Ihr Konto löschen möchten?", 'es-es' => "¿Estás seguro de que deseas eliminar tu cuenta?", 'it-it' => "Sei sicuro di voler eliminare il tuo account?", 'nl-nl' => "Weet je zeker dat je je account wilt verwijderen?", 'sv-se' => "Är du säker på att du vill radera ditt konto?", 'pt-pt' => "Tem certeza de que deseja excluir sua conta?"],
            ],
            [
                'ui',
                'delete_message',
                ["en" => "Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.", "en-us" => "Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.", 'fr-fr' => "Une fois votre compte supprimé, toutes ses ressources et données seront définitivement supprimées. Veuillez saisir votre mot de passe pour confirmer que vous souhaitez supprimer définitivement votre compte.", 'de-de' => "Sobald Ihr Konto gelöscht ist, werden alle seine Ressourcen und Daten dauerhaft gelöscht. Bitte geben Sie Ihr Passwort ein, um zu bestätigen, dass Sie Ihr Konto dauerhaft löschen möchten.", 'es-es' => "Una vez que su cuenta sea eliminada, todos sus recursos y datos serán eliminados permanentemente. Ingrese su contraseña para confirmar que desea eliminar permanentemente su cuenta.", 'it-it' => "Una volta eliminato il tuo account, tutte le sue risorse e i suoi dati verranno eliminati in modo permanente. Inserisci la tua password per confermare che desideri eliminare definitivamente il tuo account.", 'nl-nl' => "Zodra uw account is verwijderd, worden alle bronnen en gegevens ervan permanent verwijderd. Voer uw wachtwoord in om te bevestigen dat u uw account permanent wilt verwijderen.", 'sv-se' => "När ditt konto har raderats kommer alla dess resurser och data att raderas permanent. Ange ditt lösenord för att bekräfta att du vill radera ditt konto permanent.", 'pt-pt' => "Depois que sua conta for excluída, todos os seus recursos e dados serão excluídos permanentemente. Digite sua senha para confirmar que deseja excluir permanentemente sua conta."],
            ],
            [
                'ui',
                'conform_del',
                ["en" => "Confirm Delete", "en-us" => "Confirm Delete", 'fr-fr' => "Confirmer la suppression", 'de-de' => "Löschen bestätigen", 'es-es' => "Confirmar eliminación", 'it-it' => "Conferma eliminazione", 'nl-nl' => "Verwijderen bevestigen", 'sv-se' => "Bekräfta borttagning", 'pt-pt' => "Confirmar exclusão"],
            ],
            [
                'ui',
                'close_modal',
                ["en" => "Close modal", "en-us" => "Close modal", 'fr-fr' => "Fermer la modale", 'de-de' => "Modal schließen", 'es-es' => "Cerrar modal", 'it-it' => "Chiudi modale", 'nl-nl' => "Sluit modal", 'sv-se' => "Stäng modal", 'pt-pt' => "Fechar modal"],
            ],
            [
                'ui',
                'comments',
                ["en" => "Comments", "en-us" => "Comments", 'fr-fr' => "Commentaires", 'de-de' => "Kommentare", 'es-es' => "Comentarios", 'it-it' => "Commenti", 'nl-nl' => "Reacties", 'sv-se' => "Kommentarer", 'pt-pt' => "Comentários"],
            ],
            [
                'ui',
                'comment_submitted',
                ["en" => "Your comment has been submitted and is awaiting approval.", "en-us" => "Your comment has been submitted and is awaiting approval.", 'fr-fr' => "Votre commentaire a été soumis et est en attente d'approbation.", 'de-de' => "Ihr Kommentar wurde eingereicht und wartet auf Genehmigung.", 'es-es' => "Su comentario ha sido enviado y está a la espera de aprobación.", 'it-it' => "Il tuo commento è stato inviato ed è in attesa di approvazione.", 'nl-nl' => "Uw opmerking is ingediend en wacht op goedkeuring.", 'sv-se' => "Din kommentar har skickats in och väntar på godkännande.", 'pt-pt' => "Seu comentário foi enviado e está aguardando aprovação."],
            ],
            [
                'ui',
                'name',
                ["en" => "Name", "en-us" => "Name", 'fr-fr' => "Nom", 'de-de' => "Name", 'es-es' => "Nombre", 'it-it' => "Nome", 'nl-nl' => "Naam", 'sv-se' => "Namn", 'pt-pt' => "Nome"],
            ],
            [
                'ui',
                'leave_comment',
                ["en" => "Leave a Comment", "en-us" => "Leave a Comment", 'fr-fr' => "Laisser un commentaire", 'de-de' => "Einen Kommentar hinterlassen", 'es-es' => "Deja un comentario", 'it-it' => "Lascia un commento", 'nl-nl' => "Laat een reactie achter", 'sv-se' => "Lämna en kommentar", 'pt-pt' => "Deixe um comentário"],
            ],
            [
                'ui',
                'your_name',
                ["en" => "Your name", "en-us" => "Your name", 'fr-fr' => "Votre nom", 'de-de' => "Dein Name", 'es-es' => "Tu nombre", 'it-it' => "Il tuo nome", 'nl-nl' => "Jouw naam", 'sv-se' => "Ditt namn", 'pt-pt' => "Seu nome"],
            ],
            [
                'ui',
                'no_email',
                ["en" => "Will not be displayed", "en-us" => "Will not be displayed", 'fr-fr' => "Ne sera pas affiché", 'de-de' => "Wird nicht angezeigt", 'es-es' => "No será mostrado", 'it-it' => "Non sarà visualizzato", 'nl-nl' => "Wordt niet weergegeven", 'sv-se' => "Kommer inte att visas", 'pt-pt' => "Não será exibido"],
            ],
            [
                'ui',
                'comment',
                ["en" => "Comment", "en-us" => "Comment", 'fr-fr' => "Commentaire", 'de-de' => "Kommentar", 'es-es' => "Comentario", 'it-it' => "Commento", 'nl-nl' => "Opmerking", 'sv-se' => "Kommentar", 'pt-pt' => "Comentário"],
            ],
            [
                'ui',
                'share_thoughts',
                ["en" => "Share your thoughts...", "en-us" => "Share your thoughts...", 'fr-fr' => "Partagez vos pensées...", 'de-de' => "Teilen Sie Ihre Gedanken...", 'es-es' => "Comparte tus pensamientos...", 'it-it' => "Condividi i tuoi pensieri...", 'nl-nl' => "Deel je gedachten...", 'sv-se' => "Dela dina tankar...", 'pt-pt' => "Compartilhe seus pensamentos..."],
            ],
            [
                'ui',
                'max_1000',
                ["en" => "Maximum 1000 characters", "en-us" => "Maximum 1000 characters", 'fr-fr' => "Maximum 1000 caractères", 'de-de' => "Maximal 1000 Zeichen", 'es-es' => "Máximo 1000 caracteres", 'it-it' => "Massimo 1000 caratteri", 'nl-nl' => "Maximaal 1000 tekens", 'sv-se' => "Maximalt 1000 tecken", 'pt-pt' => "Máximo de 1000 caracteres"],
            ],
            [
                'ui',
                'submit_comment',
                ["en" => "Submit Comment", "en-us" => "Submit Comment", 'fr-fr' => "Soumettre un commentaire", 'de-de' => "Kommentar absenden", 'es-es' => "Enviar comentario", 'it-it' => "Invia commento", 'nl-nl' => "Reactie indienen", 'sv-se' => "Skicka kommentar", 'pt-pt' => "Enviar comentário"],
            ],
            [
                'ui',
                'no_comments',
                ["en" => "No comments yet", "en-us" => "No comments yet", 'fr-fr' => "Pas encore de commentaires", 'de-de' => "Noch keine Kommentare", 'es-es' => "Aún no hay comentarios", 'it-it' => "Nessun commento ancora", 'nl-nl' => "Nog geen reacties", 'sv-se' => "Inga kommentarer än", 'pt-pt' => "Ainda sem comentários"],
            ],
            [
                'ui',
                'first_comment',
                ["en" => "Be the first to share your thoughts!", "en-us" => "Be the first to share your thoughts!", 'fr-fr' => "Soyez le premier à partager vos pensées !", 'de-de' => "Seien Sie der Erste, der Ihre Gedanken teilt!", 'es-es' => "¡Sé el primero en compartir tus pensamientos!", 'it-it' => "Sii il primo a condividere i tuoi pensieri!", 'nl-nl' => "Wees de eerste die je gedachten deelt!", 'sv-se' => "Var den första att dela dina tankar!", 'pt-pt' => "Seja o primeiro a compartilhar seus pensamentos!"],
            ],
            [
                'notification',
                'visibility_updated',
                ["en" => "Profile visibility updated", "en-us" => "Profile visibility updated", 'fr-fr' => "Visibilité du profil mise à jour", 'de-de' => "Profil-Sichtbarkeit aktualisiert", 'es-es' => "Visibilidad del perfil actualizada", 'it-it' => "Visibilità del profilo aggiornata", 'nl-nl' => "Profielzichtbaarheid bijgewerkt", 'sv-se' => "Profilens synlighet uppdaterad", 'pt-pt' => "Visibilidade do perfil atualizada"],
            ],
            [
                'ui',
                'profile_visibility',
                ["en" => "Is my profile visible to other members ?", "en-us" => "Is my profile visible to other members ?", 'fr-fr' => "Mon profil est-il visible par les autres membres ?", 'de-de' => "Ist mein Profil für andere Mitglieder sichtbar?", 'es-es' => "¿Mi perfil es visible para otros miembros?", 'it-it' => "Il mio profilo è visibile agli altri membri?", 'nl-nl' => "Is mijn profiel zichtbaar voor andere leden?", 'sv-se' => "Är min profil synlig för andra medlemmar?", 'pt-pt' => "Meu perfil é visível para outros membros?"],
            ],
            [
                'notification',
                'address_saved',
                ["en" => "Address Saved", "en-us" => "Address Saved", 'fr-fr' => "Adresse enregistrée", 'de-de' => "Adresse gespeichert", 'es-es' => "Dirección guardada", 'it-it' => "Indirizzo salvato", 'nl-nl' => "Adres opgeslagen", 'sv-se' => "Adress sparad", 'pt-pt' => "Endereço salvo"],
            ],
            [
                'notification',
                'password_updated',
                ["en" => "Password updated", "en-us" => "Password updated", 'fr-fr' => "Mot de passe mis à jour", 'de-de' => "Passwort aktualisiert", 'es-es' => "Contraseña actualizada", 'it-it' => "Password aggiornata", 'nl-nl' => "Wachtwoord bijgewerkt", 'sv-se' => "Lösenord uppdaterat", 'pt-pt' => "Senha atualizada"],
            ],
            [
                'notification',
                'answer_saved',
                ["en" => "Answer Saved", "en-us" => "Answer Saved", 'fr-fr' => "Réponse enregistrée", 'de-de' => "Antwort gespeichert", 'es-es' => "Respuesta guardada", 'it-it' => "Risposta salvata", 'nl-nl' => "Antwoord opgeslagen", 'sv-se' => "Svar sparat", 'pt-pt' => "Resposta salva"],
            ],
            [
                'notification',
                'account_updated',
                ["en" => "Account Updated", "en-us" => "Account Updated", 'fr-fr' => "Compte mis à jour", 'de-de' => "Konto aktualisiert", 'es-es' => "Cuenta actualizada", 'it-it' => "Account aggiornato", 'nl-nl' => "Account bijgewerkt", 'sv-se' => "Konto uppdaterat", 'pt-pt' => "Conta atualizada"],
            ],
            [
                'notification',
                'profile_saved',
                ["en" => "Profile Saved", "en-us" => "Profile Saved", 'fr-fr' => "Profil enregistré", 'de-de' => "Profil gespeichert", 'es-es' => "Perfil guardado", 'it-it' => "Profilo salvato", 'nl-nl' => "Profiel opgeslagen", 'sv-se' => "Profil sparad", 'pt-pt' => "Perfil salvo"],
            ],
            [
                'notification',
                'description_saved',
                ["en" => "Description Saved", "en-us" => "Description Saved", 'fr-fr' => "Description enregistrée", 'de-de' => "Beschreibung gespeichert", 'es-es' => "Descripción guardada", 'it-it' => "Descrizione salvata", 'nl-nl' => "Beschrijving opgeslagen", 'sv-se' => "Beskrivning sparad", 'pt-pt' => "Descrição salva"],
            ],
            [
                'notification',
                'redirecting',
                ["en" => "Redirecting...", "en-us" => "Redirecting...", 'fr-fr' => "Redirection...", 'de-de' => "Weiterleitung...", 'es-es' => "Redirigiendo...", 'it-it' => "Reindirizzamento...", 'nl-nl' => "Doorverwijzen...", 'sv-se' => "Omdirigerar...", 'pt-pt' => "Redirecionando..."],
            ],
            [
                'notification',
                'account_created',
                ["en" => "Account created.", "en-us" => "Account created.", 'fr-fr' => "Compte créé.", 'de-de' => "Konto erstellt.", 'es-es' => "Cuenta creada.", 'it-it' => "Account creato.", 'nl-nl' => "Account aangemaakt.", 'sv-se' => "Konto skapat.", 'pt-pt' => "Conta criada."],
            ],
            [
                'notification',
                'account_error',
                ["en" => "An error occurred while creating your account.", "en-us" => "An error occurred while creating your account.", 'fr-fr' => "Une erreur s'est produite lors de la création de votre compte.", 'de-de' => "Beim Erstellen Ihres Kontos ist ein Fehler aufgetreten.", 'es-es' => "Se produjo un error al crear su cuenta.", 'it-it' => "Si è verificato un errore durante la creazione del tuo account.", 'nl-nl' => "Er is een fout opgetreden bij het aanmaken van uw account.", 'sv-se' => "Ett fel uppstod när ditt konto skapades.", 'pt-pt' => "Ocorreu um erro ao criar sua conta."],
            ],
            [
                'notification',
                'registration_failed',
                ["en" => "Registration failed.", "en-us" => "Registration failed.", 'fr-fr' => "Échec de l'inscription.", 'de-de' => "Registrierung fehlgeschlagen.", 'es-es' => "Registro fallido.", 'it-it' => "Registrazione fallita.", 'nl-nl' => "Registratie mislukt.", 'sv-se' => "Registreringen misslyckades.", 'pt-pt' => "Falha no registro."],
            ],
            [
                'notification',
                'reset_filters',
                ["en" => "Reset filters", "en-us" => "Reset filters", 'fr-fr' => "Réinitialiser les filtres", 'de-de' => "Filter zurücksetzen", 'es-es' => "Restablecer filtros", 'it-it' => "Reimpostare i filtri", 'nl-nl' => "Filters resetten", 'sv-se' => "Återställ filter", 'pt-pt' => "Redefinir filtros"],
            ],
        ]);

        $lines->eachSpread(fn ($group, $key, $text) => LanguageLineCustom::updateOrCreate([
            'group' => $group,
            'key' => $key,
        ], [
            'text' => $text,
        ]));
    }
}
