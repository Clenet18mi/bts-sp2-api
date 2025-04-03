<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Vinilify API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .php-example code { display: none; }
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
                    body .content .python-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://sp2-api.test";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.1.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.1.0.js") }}"></script>

</head>

<body data-languages="[&quot;php&quot;,&quot;bash&quot;,&quot;javascript&quot;,&quot;python&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
            <img src="../vinilify_logo_light.png" alt="logo" class="logo" style="padding-top: 10px;" width="100%"/>
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="php">php</button>
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                                            <button type="button" class="lang-button" data-language-name="python">python</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Rechercher">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authentification-des-requetes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentification-des-requetes">
                    <a href="#authentification-des-requetes">Authentification des requêtes</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-register">
                                <a href="#endpoints-POSTapi-v1-register">Register api</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-login">
                                <a href="#endpoints-POSTapi-v1-login">Login api</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-vinyls">
                                <a href="#endpoints-GETapi-v1-vinyls">GET api/v1/vinyls</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-vinyls-recommended">
                                <a href="#endpoints-GETapi-v1-vinyls-recommended">GET api/v1/vinyls/recommended</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-vinyls--id-">
                                <a href="#endpoints-GETapi-v1-vinyls--id-">GET api/v1/vinyls/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v1-vinyls-store">
                                <a href="#endpoints-POSTapi-v1-vinyls-store">Store a newly created resource in storage.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-vinyls--vinyl_id--edit">
                                <a href="#endpoints-GETapi-v1-vinyls--vinyl_id--edit">Show the form for editing the specified resource.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v1-vinyls--id-">
                                <a href="#endpoints-PUTapi-v1-vinyls--id-">Update the specified resource in storage.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PATCHapi-v1-vinyls--vinyl_id-">
                                <a href="#endpoints-PATCHapi-v1-vinyls--vinyl_id-">Update the specified resource in storage.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-v1-vinyls--id-">
                                <a href="#endpoints-DELETEapi-v1-vinyls--id-">Remove the specified resource from storage.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-playlists">
                                <a href="#endpoints-GETapi-v1-playlists">GET api/v1/playlists</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-genres">
                                <a href="#endpoints-GETapi-v1-genres">GET api/v1/genres</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-loans">
                                <a href="#endpoints-GETapi-v1-loans">Display a listing of the resource.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-loans--id-">
                                <a href="#endpoints-GETapi-v1-loans--id-">Display the specified resource.</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-user--id--loans">
                                <a href="#endpoints-GETapi-v1-user--id--loans">GET api/v1/user/{id}/loans</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-user">
                                <a href="#endpoints-GETapi-v1-user">GET api/v1/user</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v1-user-all">
                                <a href="#endpoints-GETapi-v1-user-all">GET api/v1/user/all</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi--fallbackPlaceholder-">
                                <a href="#endpoints-GETapi--fallbackPlaceholder-">GET api/{fallbackPlaceholder}</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">Voir la collection Postman</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">Voir la spécification OpenAPI</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Dernière Màj: April 3, 2025</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>API REST pour les applications Vinilify Web (gestionnaires), Vinilify Bureau (personnel médiathèque) et Vinilify Mobile (utilisateurs)</p>
<aside>
    <strong>URL de base</strong>: <code>http://sp2-api.test</code>
</aside>
<p>Cette documentation vise à fournir toutes les informations dont vous avez besoin pour travailler avec notre API Vinilify.</p>
<p>Vinilify est un système de gestion de vinyles qui permet de moderniser et rationaliser la gestion des vinyles, des prêts et des retours au sein d'une médiathèque. L'API dessert trois plateformes :</p>
<ul>
<li><b>Vinilify Web</b> : Pour les gestionnaires (administration complète)</li>
<li><b>Vinilify Bureau</b> : Pour le personnel de la médiathèque (gestion quotidienne)</li>
<li><b>Vinilify Mobile</b> : Pour les utilisateurs (recherche, réservation et gestion des prêts)</li>
</ul>
<aside>Au fur et à mesure que vous faites défiler, vous verrez des exemples de code pour travailler avec l'API dans différents langages de programmation dans la zone sombre à droite (ou comme partie du contenu sur mobile). Vous pouvez changer le langage utilisé avec les onglets en haut à droite (ou depuis le menu de navigation en haut à gauche sur mobile).</aside>

        <h1 id="authentification-des-requetes">Authentification des requêtes</h1>
<p>Pour authentifier les requêtes, incluez un en-tête <strong><code>Authorization</code></strong> avec la valeur <strong><code>"Bearer {VOTRE_TOKEN}"</code></strong>.</p>
<p>Tous les points de terminaison authentifiés sont marqués avec un badge <code>requiert une authentification</code> dans la documentation ci-dessous.</p>
<p>Vous pouvez récupérer votre token en visitant votre tableau de bord et en cliquant sur <b>Générer un token API</b>.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-POSTapi-v1-register">Register api</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-register">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/register';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'name' =&gt; 'nesciunt',
            'email' =&gt; 'esther53@example.com',
            'password' =&gt; 'aut',
            'c_password' =&gt; 'a',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://sp2-api.test/api/v1/register" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"nesciunt\",
    \"email\": \"esther53@example.com\",
    \"password\": \"aut\",
    \"c_password\": \"a\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/register"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "nesciunt",
    "email": "esther53@example.com",
    "password": "aut",
    "c_password": "a"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/register'
payload = {
    "name": "nesciunt",
    "email": "esther53@example.com",
    "password": "aut",
    "c_password": "a"
}
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers, json=payload)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-register">
</span>
<span id="execution-results-POSTapi-v1-register" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v1-register"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-register"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-register" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-register">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v1-register" data-method="POST"
      data-path="api/v1/register"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-register', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-register"
                    onclick="tryItOut('POSTapi-v1-register');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-register"
                    onclick="cancelTryOut('POSTapi-v1-register');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-register"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/register</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-register"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Paramètres de corps</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="name"                data-endpoint="POSTapi-v1-register"
               value="nesciunt"
               data-component="body">
    <br>
<p>Example: <code>nesciunt</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v1-register"
               value="esther53@example.com"
               data-component="body">
    <br>
<p>Must be a valid email address. Example: <code>esther53@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v1-register"
               value="aut"
               data-component="body">
    <br>
<p>Example: <code>aut</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>c_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="c_password"                data-endpoint="POSTapi-v1-register"
               value="a"
               data-component="body">
    <br>
<p>The value and <code>password</code> must match. Example: <code>a</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v1-login">Login api</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-login">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/login';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://sp2-api.test/api/v1/login" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/login"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/login'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-login">
</span>
<span id="execution-results-POSTapi-v1-login" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v1-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-login"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-login" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-login">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v1-login" data-method="POST"
      data-path="api/v1/login"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-login', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-login"
                    onclick="tryItOut('POSTapi-v1-login');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-login"
                    onclick="cancelTryOut('POSTapi-v1-login');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-login"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-login"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-vinyls">GET api/v1/vinyls</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-vinyls">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/vinyls" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-vinyls">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-vinyls" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-vinyls"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-vinyls"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-vinyls" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-vinyls">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-vinyls" data-method="GET"
      data-path="api/v1/vinyls"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-vinyls', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-vinyls"
                    onclick="tryItOut('GETapi-v1-vinyls');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-vinyls"
                    onclick="cancelTryOut('GETapi-v1-vinyls');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-vinyls"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/vinyls</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-vinyls"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-vinyls"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-vinyls"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-vinyls-recommended">GET api/v1/vinyls/recommended</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-vinyls-recommended">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/recommended';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/vinyls/recommended" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/recommended"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/recommended'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-vinyls-recommended">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-vinyls-recommended" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-vinyls-recommended"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-vinyls-recommended"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-vinyls-recommended" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-vinyls-recommended">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-vinyls-recommended" data-method="GET"
      data-path="api/v1/vinyls/recommended"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-vinyls-recommended', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-vinyls-recommended"
                    onclick="tryItOut('GETapi-v1-vinyls-recommended');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-vinyls-recommended"
                    onclick="cancelTryOut('GETapi-v1-vinyls-recommended');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-vinyls-recommended"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/vinyls/recommended</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-vinyls-recommended"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-vinyls-recommended"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-vinyls-recommended"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-vinyls--id-">GET api/v1/vinyls/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-vinyls--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/sunt';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/vinyls/sunt" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/sunt"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/sunt'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-vinyls--id-">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-vinyls--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-vinyls--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-vinyls--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-vinyls--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-vinyls--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-vinyls--id-" data-method="GET"
      data-path="api/v1/vinyls/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-vinyls--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-vinyls--id-"
                    onclick="tryItOut('GETapi-v1-vinyls--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-vinyls--id-"
                    onclick="cancelTryOut('GETapi-v1-vinyls--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-vinyls--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/vinyls/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-vinyls--id-"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-vinyls--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-vinyls--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-vinyls--id-"
               value="sunt"
               data-component="url">
    <br>
<p>The ID of the vinyl. Example: <code>sunt</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v1-vinyls-store">Store a newly created resource in storage.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v1-vinyls-store">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/store';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://sp2-api.test/api/v1/vinyls/store" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/store"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/store'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v1-vinyls-store">
</span>
<span id="execution-results-POSTapi-v1-vinyls-store" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v1-vinyls-store"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v1-vinyls-store"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v1-vinyls-store" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v1-vinyls-store">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v1-vinyls-store" data-method="POST"
      data-path="api/v1/vinyls/store"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-vinyls-store', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v1-vinyls-store"
                    onclick="tryItOut('POSTapi-v1-vinyls-store');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v1-vinyls-store"
                    onclick="cancelTryOut('POSTapi-v1-vinyls-store');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v1-vinyls-store"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v1/vinyls/store</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v1-vinyls-store"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-v1-vinyls-store"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-v1-vinyls-store"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-vinyls--vinyl_id--edit">Show the form for editing the specified resource.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-vinyls--vinyl_id--edit">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/1/edit';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/vinyls/1/edit" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/1/edit"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/1/edit'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-vinyls--vinyl_id--edit">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-vinyls--vinyl_id--edit" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-vinyls--vinyl_id--edit"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-vinyls--vinyl_id--edit"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-vinyls--vinyl_id--edit" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-vinyls--vinyl_id--edit">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-vinyls--vinyl_id--edit" data-method="GET"
      data-path="api/v1/vinyls/{vinyl_id}/edit"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-vinyls--vinyl_id--edit', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-vinyls--vinyl_id--edit"
                    onclick="tryItOut('GETapi-v1-vinyls--vinyl_id--edit');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-vinyls--vinyl_id--edit"
                    onclick="cancelTryOut('GETapi-v1-vinyls--vinyl_id--edit');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-vinyls--vinyl_id--edit"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/vinyls/{vinyl_id}/edit</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-vinyls--vinyl_id--edit"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-vinyls--vinyl_id--edit"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-vinyls--vinyl_id--edit"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>vinyl_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="vinyl_id"                data-endpoint="GETapi-v1-vinyls--vinyl_id--edit"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vinyl. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-v1-vinyls--id-">Update the specified resource in storage.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v1-vinyls--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/1';
$response = $client-&gt;put(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://sp2-api.test/api/v1/vinyls/1" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/1"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PUT",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/1'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('PUT', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-PUTapi-v1-vinyls--id-">
</span>
<span id="execution-results-PUTapi-v1-vinyls--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-PUTapi-v1-vinyls--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v1-vinyls--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v1-vinyls--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v1-vinyls--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-PUTapi-v1-vinyls--id-" data-method="PUT"
      data-path="api/v1/vinyls/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-vinyls--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v1-vinyls--id-"
                    onclick="tryItOut('PUTapi-v1-vinyls--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v1-vinyls--id-"
                    onclick="cancelTryOut('PUTapi-v1-vinyls--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v1-vinyls--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v1/vinyls/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v1-vinyls--id-"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-v1-vinyls--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-v1-vinyls--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-v1-vinyls--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vinyl. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PATCHapi-v1-vinyls--vinyl_id-">Update the specified resource in storage.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PATCHapi-v1-vinyls--vinyl_id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/1';
$response = $client-&gt;patch(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://sp2-api.test/api/v1/vinyls/1" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/1"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/1'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('PATCH', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-PATCHapi-v1-vinyls--vinyl_id-">
</span>
<span id="execution-results-PATCHapi-v1-vinyls--vinyl_id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-PATCHapi-v1-vinyls--vinyl_id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-v1-vinyls--vinyl_id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-v1-vinyls--vinyl_id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-v1-vinyls--vinyl_id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-PATCHapi-v1-vinyls--vinyl_id-" data-method="PATCH"
      data-path="api/v1/vinyls/{vinyl_id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-v1-vinyls--vinyl_id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-v1-vinyls--vinyl_id-"
                    onclick="tryItOut('PATCHapi-v1-vinyls--vinyl_id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-v1-vinyls--vinyl_id-"
                    onclick="cancelTryOut('PATCHapi-v1-vinyls--vinyl_id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-v1-vinyls--vinyl_id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/v1/vinyls/{vinyl_id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-v1-vinyls--vinyl_id-"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-v1-vinyls--vinyl_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-v1-vinyls--vinyl_id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>vinyl_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="vinyl_id"                data-endpoint="PATCHapi-v1-vinyls--vinyl_id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vinyl. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-DELETEapi-v1-vinyls--id-">Remove the specified resource from storage.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-v1-vinyls--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/vinyls/1';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://sp2-api.test/api/v1/vinyls/1" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/vinyls/1"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/vinyls/1'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('DELETE', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-DELETEapi-v1-vinyls--id-">
</span>
<span id="execution-results-DELETEapi-v1-vinyls--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-DELETEapi-v1-vinyls--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-v1-vinyls--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-v1-vinyls--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-v1-vinyls--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-DELETEapi-v1-vinyls--id-" data-method="DELETE"
      data-path="api/v1/vinyls/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-v1-vinyls--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-v1-vinyls--id-"
                    onclick="tryItOut('DELETEapi-v1-vinyls--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-v1-vinyls--id-"
                    onclick="cancelTryOut('DELETEapi-v1-vinyls--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-v1-vinyls--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/v1/vinyls/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-v1-vinyls--id-"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-v1-vinyls--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-v1-vinyls--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-v1-vinyls--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the vinyl. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v1-playlists">GET api/v1/playlists</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-playlists">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/playlists';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/playlists" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/playlists"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/playlists'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-playlists">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-playlists" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-playlists"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-playlists"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-playlists" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-playlists">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-playlists" data-method="GET"
      data-path="api/v1/playlists"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-playlists', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-playlists"
                    onclick="tryItOut('GETapi-v1-playlists');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-playlists"
                    onclick="cancelTryOut('GETapi-v1-playlists');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-playlists"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/playlists</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-playlists"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-playlists"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-playlists"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-genres">GET api/v1/genres</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-genres">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/genres';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/genres" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/genres"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/genres'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-genres">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-genres" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-genres"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-genres"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-genres" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-genres">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-genres" data-method="GET"
      data-path="api/v1/genres"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-genres', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-genres"
                    onclick="tryItOut('GETapi-v1-genres');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-genres"
                    onclick="cancelTryOut('GETapi-v1-genres');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-genres"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/genres</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-genres"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-genres"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-genres"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-loans">Display a listing of the resource.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-loans">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/loans';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/loans" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/loans"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/loans'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-loans">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-loans" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-loans"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-loans"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-loans" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-loans">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-loans" data-method="GET"
      data-path="api/v1/loans"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-loans', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-loans"
                    onclick="tryItOut('GETapi-v1-loans');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-loans"
                    onclick="cancelTryOut('GETapi-v1-loans');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-loans"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/loans</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-loans"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-loans"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-loans"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-loans--id-">Display the specified resource.</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-loans--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/loans/vero';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/loans/vero" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/loans/vero"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/loans/vero'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-loans--id-">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-loans--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-loans--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-loans--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-loans--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-loans--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-loans--id-" data-method="GET"
      data-path="api/v1/loans/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-loans--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-loans--id-"
                    onclick="tryItOut('GETapi-v1-loans--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-loans--id-"
                    onclick="cancelTryOut('GETapi-v1-loans--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-loans--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/loans/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-loans--id-"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-loans--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-loans--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-loans--id-"
               value="vero"
               data-component="url">
    <br>
<p>The ID of the loan. Example: <code>vero</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v1-user--id--loans">GET api/v1/user/{id}/loans</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-user--id--loans">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/user/eum/loans';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/user/eum/loans" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/user/eum/loans"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/user/eum/loans'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-user--id--loans">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-user--id--loans" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-user--id--loans"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-user--id--loans"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-user--id--loans" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-user--id--loans">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-user--id--loans" data-method="GET"
      data-path="api/v1/user/{id}/loans"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user--id--loans', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-user--id--loans"
                    onclick="tryItOut('GETapi-v1-user--id--loans');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-user--id--loans"
                    onclick="cancelTryOut('GETapi-v1-user--id--loans');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-user--id--loans"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/user/{id}/loans</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-user--id--loans"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-user--id--loans"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-user--id--loans"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="id"                data-endpoint="GETapi-v1-user--id--loans"
               value="eum"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>eum</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v1-user">GET api/v1/user</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-user">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/user';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/user" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/user"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/user'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-user">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-user" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-user"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-user" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-user">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-user" data-method="GET"
      data-path="api/v1/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-user"
                    onclick="tryItOut('GETapi-v1-user');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-user"
                    onclick="cancelTryOut('GETapi-v1-user');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-user"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-user"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v1-user-all">GET api/v1/user/all</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v1-user-all">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/v1/user/all';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/v1/user/all" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/v1/user/all"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/v1/user/all'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v1-user-all">
            <blockquote>
            <p>Réponse d&#039;exemple (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-v1-user-all" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v1-user-all"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v1-user-all"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v1-user-all" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v1-user-all">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v1-user-all" data-method="GET"
      data-path="api/v1/user/all"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user-all', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v1-user-all"
                    onclick="tryItOut('GETapi-v1-user-all');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v1-user-all"
                    onclick="cancelTryOut('GETapi-v1-user-all');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v1-user-all"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v1/user/all</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v1-user-all"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-v1-user-all"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-v1-user-all"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi--fallbackPlaceholder-">GET api/{fallbackPlaceholder}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi--fallbackPlaceholder-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp2-api.test/api/8N&gt;';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://sp2-api.test/api/8N&amp;gt;" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp2-api.test/api/8N&amp;gt;"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp2-api.test/api/8N&amp;gt;'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi--fallbackPlaceholder-">
            <blockquote>
            <p>Réponse d&#039;exemple (404):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: {
        &quot;message&quot;: &quot;Route Not Found&quot;,
        &quot;status_code&quot;: 404,
        &quot;request_details&quot;: {
            &quot;method&quot;: &quot;GET&quot;,
            &quot;original_uri&quot;: &quot;api/8N&gt;&quot;,
            &quot;decoded_uri&quot;: &quot;api/8N&gt;&quot;
        },
        &quot;suggestions&quot;: [
            &quot;Verify the endpoint URL&quot;,
            &quot;Check API documentation&quot;,
            &quot;Confirm HTTP method is correct&quot;
        ],
        &quot;support_links&quot;: {
            &quot;documentation&quot;: &quot;http://sp2-api.test/docs&quot;
        }
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi--fallbackPlaceholder-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi--fallbackPlaceholder-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi--fallbackPlaceholder-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi--fallbackPlaceholder-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi--fallbackPlaceholder-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi--fallbackPlaceholder-" data-method="GET"
      data-path="api/{fallbackPlaceholder}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi--fallbackPlaceholder-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi--fallbackPlaceholder-"
                    onclick="tryItOut('GETapi--fallbackPlaceholder-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi--fallbackPlaceholder-"
                    onclick="cancelTryOut('GETapi--fallbackPlaceholder-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi--fallbackPlaceholder-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/{fallbackPlaceholder}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi--fallbackPlaceholder-"
               value="Bearer {VOTRE_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {VOTRE_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi--fallbackPlaceholder-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi--fallbackPlaceholder-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>Paramètres d&#039;URL</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>fallbackPlaceholder</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="fallbackPlaceholder"                data-endpoint="GETapi--fallbackPlaceholder-"
               value="8N>"
               data-component="url">
    <br>
<p>Example: <code>8N&gt;</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="php">php</button>
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                                                        <button type="button" class="lang-button" data-language-name="python">python</button>
                            </div>
            </div>
</div>
</body>
</html>
