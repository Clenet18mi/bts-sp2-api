<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Alizon API Documentation</title>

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
        var tryItOutBaseUrl = "http://sp1-api.test";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-4.38.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-4.38.0.js") }}"></script>

</head>

<body data-languages="[&quot;php&quot;,&quot;bash&quot;,&quot;javascript&quot;,&quot;python&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
            <img src="../alizon_logo_light.png" alt="logo" class="logo" style="padding-top: 10px;" width="100%"/>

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
                                                    <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-register">
                                <a href="#endpoints-POSTapi-v2-register">Register api</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-login">
                                <a href="#endpoints-POSTapi-v2-login">Login api</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-user">
                                <a href="#endpoints-POSTapi-v2-user">POST api/v2/user</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-user-profile">
                                <a href="#endpoints-GETapi-v2-user-profile">GET api/v2/user/profile</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-user--id-">
                                <a href="#endpoints-GETapi-v2-user--id-">GET api/v2/user/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-bookings">
                                <a href="#endpoints-GETapi-v2-bookings">GET api/v2/bookings</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-bookings-vehicles">
                                <a href="#endpoints-GETapi-v2-bookings-vehicles">GET api/v2/bookings/vehicles</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-bookings--id-">
                                <a href="#endpoints-GETapi-v2-bookings--id-">GET api/v2/bookings/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-vehicles--id-">
                                <a href="#endpoints-GETapi-v2-vehicles--id-">GET api/v2/vehicles/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-vehicles-add">
                                <a href="#endpoints-POSTapi-v2-vehicles-add">POST api/v2/vehicles/add</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v2-vehicles-update--id-">
                                <a href="#endpoints-PUTapi-v2-vehicles-update--id-">PUT api/v2/vehicles/update/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-vehicles-sell">
                                <a href="#endpoints-POSTapi-v2-vehicles-sell">POST api/v2/vehicles/sell</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-reports">
                                <a href="#endpoints-GETapi-v2-reports">GET api/v2/reports</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-v2-reports--id-">
                                <a href="#endpoints-GETapi-v2-reports--id-">GET api/v2/reports/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-v2-reports-add">
                                <a href="#endpoints-POSTapi-v2-reports-add">POST api/v2/reports/add</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-v2-reports-update--id-">
                                <a href="#endpoints-PUTapi-v2-reports-update--id-">PUT api/v2/reports/update/{id}</a>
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
        <li>Dernière Màj: December 12, 2024</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>Seven API REST pour les applications 7Travel (web), 7Check (mobile) et 7Activity (desktop)</p>
<aside>
    <strong>URL de base</strong>: <code>http://sp1-api.test</code>
</aside>
<p>Cette documentation vise à fournir toutes les informations dont vous avez besoin pour travailler avec notre API.</p>
<aside>Au fur et à mesure que vous faites défiler, vous verrez des exemples de code pour travailler avec l'API dans différents langages de programmation dans la zone sombre à droite (ou comme partie du contenu sur mobile). Vous pouvez changer le langage utilisé avec les onglets en haut à droite (ou depuis le menu de navigation en haut à gauche sur mobile).</aside>

        <h1 id="authentification-des-requetes">Authentification des requêtes</h1>
<p>Pour authentifier les requêtes, incluez un en-tête <strong><code>Authorization</code></strong> avec la valeur <strong><code>"Bearer {VOTRE_TOKEN}"</code></strong>.</p>
<p>Tous les points de terminaison authentifiés sont marqués avec un badge <code>requiert une authentification</code> dans la documentation ci-dessous.</p>
<p>Vous pouvez récupérer votre token en visitant votre tableau de bord et en cliquant sur <b>Générer un token API</b>.</p>

        <h1 id="endpoints">Endpoints</h1>



                                <h2 id="endpoints-POSTapi-v2-register">Register api</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-register">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/register';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {VOTRE_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
        ],
        'json' =&gt; [
            'name' =&gt; 'iste',
            'email' =&gt; 'zwhite@example.com',
            'password' =&gt; 'sed',
            'c_password' =&gt; 'repudiandae',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://sp1-api.test/api/v2/register" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"name\": \"iste\",
    \"email\": \"zwhite@example.com\",
    \"password\": \"sed\",
    \"c_password\": \"repudiandae\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/register"
);

const headers = {
    "Authorization": "Bearer {VOTRE_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "name": "iste",
    "email": "zwhite@example.com",
    "password": "sed",
    "c_password": "repudiandae"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="python-example">
    <pre><code class="language-python">import requests
import json

url = 'http://sp1-api.test/api/v2/register'
payload = {
    "name": "iste",
    "email": "zwhite@example.com",
    "password": "sed",
    "c_password": "repudiandae"
}
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers, json=payload)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-register">
</span>
<span id="execution-results-POSTapi-v2-register" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v2-register"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-register"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-register" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-register">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v2-register" data-method="POST"
      data-path="api/v2/register"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-register', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-register"
                    onclick="tryItOut('POSTapi-v1-register');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-register"
                    onclick="cancelTryOut('POSTapi-v1-register');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-register"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/register</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-register"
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
                              name="Content-Type"                data-endpoint="POSTapi-v2-register"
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
                              name="Accept"                data-endpoint="POSTapi-v2-register"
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
                              name="name"                data-endpoint="POSTapi-v2-register"
               value="iste"
               data-component="body">
    <br>
<p>Example: <code>iste</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-v2-register"
               value="zwhite@example.com"
               data-component="body">
    <br>
<p>validation.email. Example: <code>zwhite@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-v2-register"
               value="sed"
               data-component="body">
    <br>
<p>Example: <code>sed</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>c_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="c_password"                data-endpoint="POSTapi-v2-register"
               value="repudiandae"
               data-component="body">
    <br>
<p>The value and <code>password</code> must match. Example: <code>repudiandae</code></p>
        </div>
        </form>

                    <h2 id="endpoints-POSTapi-v2-login">Login api</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-login">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/login';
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
    "http://sp1-api.test/api/v2/login" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/login"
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

url = 'http://sp1-api.test/api/v2/login'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-login">
</span>
<span id="execution-results-POSTapi-v2-login" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v2-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-login"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-login" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-login">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v2-login" data-method="POST"
      data-path="api/v2/login"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-login', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-login"
                    onclick="tryItOut('POSTapi-v1-login');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-login"
                    onclick="cancelTryOut('POSTapi-v1-login');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-login"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-login"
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
                              name="Content-Type"                data-endpoint="POSTapi-v2-login"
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
                              name="Accept"                data-endpoint="POSTapi-v2-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-v2-user">POST api/v2/user</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-user">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/user';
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
    "http://sp1-api.test/api/v2/user" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/user"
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

url = 'http://sp1-api.test/api/v2/user'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-user">
</span>
<span id="execution-results-POSTapi-v2-user" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v2-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-user"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-user" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-user">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v2-user" data-method="POST"
      data-path="api/v2/user"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-user', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-user"
                    onclick="tryItOut('POSTapi-v1-user');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-user"
                    onclick="cancelTryOut('POSTapi-v1-user');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-user"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-user"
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
                              name="Content-Type"                data-endpoint="POSTapi-v2-user"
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
                              name="Accept"                data-endpoint="POSTapi-v2-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-user-profile">GET api/v2/user/profile</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-user-profile">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/user/profile';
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
    --get "http://sp1-api.test/api/v2/user/profile" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/user/profile"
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

url = 'http://sp1-api.test/api/v2/user/profile'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-user-profile">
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
<span id="execution-results-GETapi-v2-user-profile" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-user-profile"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-user-profile"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-user-profile" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-user-profile">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-user-profile" data-method="GET"
      data-path="api/v2/user/profile"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user-profile', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-user-profile"
                    onclick="tryItOut('GETapi-v1-user-profile');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-user-profile"
                    onclick="cancelTryOut('GETapi-v1-user-profile');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-user-profile"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/user/profile</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-user-profile"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-user-profile"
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
                              name="Accept"                data-endpoint="GETapi-v2-user-profile"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-user--id-">GET api/v2/user/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-user--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/user/velit';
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
    --get "http://sp1-api.test/api/v2/user/velit" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/user/velit"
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

url = 'http://sp1-api.test/api/v2/user/velit'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-user--id-">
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
<span id="execution-results-GETapi-v2-user--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-user--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-user--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-user--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-user--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-user--id-" data-method="GET"
      data-path="api/v2/user/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-user--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-user--id-"
                    onclick="tryItOut('GETapi-v1-user--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-user--id-"
                    onclick="cancelTryOut('GETapi-v1-user--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-user--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/user/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-user--id-"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-user--id-"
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
                              name="Accept"                data-endpoint="GETapi-v2-user--id-"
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
                              name="id"                data-endpoint="GETapi-v2-user--id-"
               value="velit"
               data-component="url">
    <br>
<p>The ID of the user. Example: <code>velit</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-bookings">GET api/v2/bookings</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-bookings">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/bookings';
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
    --get "http://sp1-api.test/api/v2/bookings" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/bookings"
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

url = 'http://sp1-api.test/api/v2/bookings'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-bookings">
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
<span id="execution-results-GETapi-v2-bookings" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-bookings"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-bookings"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-bookings" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-bookings">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-bookings" data-method="GET"
      data-path="api/v2/bookings"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-bookings', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-bookings"
                    onclick="tryItOut('GETapi-v1-bookings');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-bookings"
                    onclick="cancelTryOut('GETapi-v1-bookings');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-bookings"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/bookings</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-bookings"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-bookings"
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
                              name="Accept"                data-endpoint="GETapi-v2-bookings"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-bookings-vehicles">GET api/v2/bookings/vehicles</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-bookings-vehicles">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/bookings/vehicles';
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
    --get "http://sp1-api.test/api/v2/bookings/vehicles" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/bookings/vehicles"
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

url = 'http://sp1-api.test/api/v2/bookings/vehicles'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-bookings-vehicles">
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
<span id="execution-results-GETapi-v2-bookings-vehicles" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-bookings-vehicles"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-bookings-vehicles"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-bookings-vehicles" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-bookings-vehicles">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-bookings-vehicles" data-method="GET"
      data-path="api/v2/bookings/vehicles"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-bookings-vehicles', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-bookings-vehicles"
                    onclick="tryItOut('GETapi-v1-bookings-vehicles');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-bookings-vehicles"
                    onclick="cancelTryOut('GETapi-v1-bookings-vehicles');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-bookings-vehicles"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/bookings/vehicles</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-bookings-vehicles"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-bookings-vehicles"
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
                              name="Accept"                data-endpoint="GETapi-v2-bookings-vehicles"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-bookings--id-">GET api/v2/bookings/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-bookings--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/bookings/soluta';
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
    --get "http://sp1-api.test/api/v2/bookings/soluta" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/bookings/soluta"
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

url = 'http://sp1-api.test/api/v2/bookings/soluta'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-bookings--id-">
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
<span id="execution-results-GETapi-v2-bookings--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-bookings--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-bookings--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-bookings--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-bookings--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-bookings--id-" data-method="GET"
      data-path="api/v2/bookings/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-bookings--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-bookings--id-"
                    onclick="tryItOut('GETapi-v1-bookings--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-bookings--id-"
                    onclick="cancelTryOut('GETapi-v1-bookings--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-bookings--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/bookings/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-bookings--id-"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-bookings--id-"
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
                              name="Accept"                data-endpoint="GETapi-v2-bookings--id-"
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
                              name="id"                data-endpoint="GETapi-v2-bookings--id-"
               value="soluta"
               data-component="url">
    <br>
<p>The ID of the booking. Example: <code>soluta</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-v2-vehicles--id-">GET api/v2/vehicles/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-vehicles--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/vehicles/animi';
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
    --get "http://sp1-api.test/api/v2/vehicles/animi" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/vehicles/animi"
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

url = 'http://sp1-api.test/api/v2/vehicles/animi'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-vehicles--id-">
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
<span id="execution-results-GETapi-v2-vehicles--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-vehicles--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-vehicles--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-vehicles--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-vehicles--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-vehicles--id-" data-method="GET"
      data-path="api/v2/vehicles/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-vehicles--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-vehicles--id-"
                    onclick="tryItOut('GETapi-v1-vehicles--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-vehicles--id-"
                    onclick="cancelTryOut('GETapi-v1-vehicles--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-vehicles--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/vehicles/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-vehicles--id-"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-vehicles--id-"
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
                              name="Accept"                data-endpoint="GETapi-v2-vehicles--id-"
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
                              name="id"                data-endpoint="GETapi-v2-vehicles--id-"
               value="animi"
               data-component="url">
    <br>
<p>The ID of the vehicle. Example: <code>animi</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v2-vehicles-add">POST api/v2/vehicles/add</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-vehicles-add">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/vehicles/add';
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
    "http://sp1-api.test/api/v2/vehicles/add" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/vehicles/add"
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

url = 'http://sp1-api.test/api/v2/vehicles/add'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-vehicles-add">
</span>
<span id="execution-results-POSTapi-v2-vehicles-add" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v2-vehicles-add"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-vehicles-add"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-vehicles-add" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-vehicles-add">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v2-vehicles-add" data-method="POST"
      data-path="api/v2/vehicles/add"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-vehicles-add', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-vehicles-add"
                    onclick="tryItOut('POSTapi-v1-vehicles-add');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-vehicles-add"
                    onclick="cancelTryOut('POSTapi-v1-vehicles-add');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-vehicles-add"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/vehicles/add</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-vehicles-add"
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
                              name="Content-Type"                data-endpoint="POSTapi-v2-vehicles-add"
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
                              name="Accept"                data-endpoint="POSTapi-v2-vehicles-add"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-PUTapi-v2-vehicles-update--id-">PUT api/v2/vehicles/update/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v2-vehicles-update--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/vehicles/update/cupiditate';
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
    "http://sp1-api.test/api/v2/vehicles/update/cupiditate" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/vehicles/update/cupiditate"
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

url = 'http://sp1-api.test/api/v2/vehicles/update/cupiditate'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('PUT', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-PUTapi-v2-vehicles-update--id-">
</span>
<span id="execution-results-PUTapi-v2-vehicles-update--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-PUTapi-v2-vehicles-update--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v2-vehicles-update--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v2-vehicles-update--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v2-vehicles-update--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-PUTapi-v2-vehicles-update--id-" data-method="PUT"
      data-path="api/v2/vehicles/update/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-vehicles-update--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v2-vehicles-update--id-"
                    onclick="tryItOut('PUTapi-v1-vehicles-update--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v2-vehicles-update--id-"
                    onclick="cancelTryOut('PUTapi-v1-vehicles-update--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v2-vehicles-update--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v2/vehicles/update/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v2-vehicles-update--id-"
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
                              name="Content-Type"                data-endpoint="PUTapi-v2-vehicles-update--id-"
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
                              name="Accept"                data-endpoint="PUTapi-v2-vehicles-update--id-"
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
                              name="id"                data-endpoint="PUTapi-v2-vehicles-update--id-"
               value="cupiditate"
               data-component="url">
    <br>
<p>The ID of the update. Example: <code>cupiditate</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v2-vehicles-sell">POST api/v2/vehicles/sell</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-vehicles-sell">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/vehicles/sell';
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
    "http://sp1-api.test/api/v2/vehicles/sell" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/vehicles/sell"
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

url = 'http://sp1-api.test/api/v2/vehicles/sell'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-vehicles-sell">
</span>
<span id="execution-results-POSTapi-v2-vehicles-sell" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v2-vehicles-sell"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-vehicles-sell"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-vehicles-sell" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-vehicles-sell">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v2-vehicles-sell" data-method="POST"
      data-path="api/v2/vehicles/sell"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-vehicles-sell', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-vehicles-sell"
                    onclick="tryItOut('POSTapi-v1-vehicles-sell');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-vehicles-sell"
                    onclick="cancelTryOut('POSTapi-v1-vehicles-sell');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-vehicles-sell"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/vehicles/sell</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-vehicles-sell"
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
                              name="Content-Type"                data-endpoint="POSTapi-v2-vehicles-sell"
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
                              name="Accept"                data-endpoint="POSTapi-v2-vehicles-sell"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-reports">GET api/v2/reports</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-reports">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/reports';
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
    --get "http://sp1-api.test/api/v2/reports" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/reports"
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

url = 'http://sp1-api.test/api/v2/reports'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-reports">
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
<span id="execution-results-GETapi-v2-reports" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-reports"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-reports"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-reports" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-reports">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-reports" data-method="GET"
      data-path="api/v2/reports"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reports', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-reports"
                    onclick="tryItOut('GETapi-v1-reports');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-reports"
                    onclick="cancelTryOut('GETapi-v1-reports');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-reports"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/reports</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-reports"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-reports"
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
                              name="Accept"                data-endpoint="GETapi-v2-reports"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-v2-reports--id-">GET api/v2/reports/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-v2-reports--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/reports/est';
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
    --get "http://sp1-api.test/api/v2/reports/est" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/reports/est"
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

url = 'http://sp1-api.test/api/v2/reports/est'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('GET', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-GETapi-v2-reports--id-">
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
<span id="execution-results-GETapi-v2-reports--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-GETapi-v2-reports--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-v2-reports--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-v2-reports--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-GETapi-v2-reports--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-GETapi-v2-reports--id-" data-method="GET"
      data-path="api/v2/reports/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-v1-reports--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-v2-reports--id-"
                    onclick="tryItOut('GETapi-v1-reports--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-v2-reports--id-"
                    onclick="cancelTryOut('GETapi-v1-reports--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-v2-reports--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/v2/reports/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-v2-reports--id-"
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
                              name="Content-Type"                data-endpoint="GETapi-v2-reports--id-"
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
                              name="Accept"                data-endpoint="GETapi-v2-reports--id-"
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
                              name="id"                data-endpoint="GETapi-v2-reports--id-"
               value="est"
               data-component="url">
    <br>
<p>The ID of the report. Example: <code>est</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-POSTapi-v2-reports-add">POST api/v2/reports/add</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-POSTapi-v2-reports-add">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/reports/add';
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
    "http://sp1-api.test/api/v2/reports/add" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/reports/add"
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

url = 'http://sp1-api.test/api/v2/reports/add'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('POST', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-POSTapi-v2-reports-add">
</span>
<span id="execution-results-POSTapi-v2-reports-add" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-POSTapi-v2-reports-add"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-v2-reports-add"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-v2-reports-add" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-POSTapi-v2-reports-add">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-POSTapi-v2-reports-add" data-method="POST"
      data-path="api/v2/reports/add"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-v1-reports-add', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-v2-reports-add"
                    onclick="tryItOut('POSTapi-v1-reports-add');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-v2-reports-add"
                    onclick="cancelTryOut('POSTapi-v1-reports-add');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-v2-reports-add"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/v2/reports/add</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-v2-reports-add"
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
                              name="Content-Type"                data-endpoint="POSTapi-v2-reports-add"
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
                              name="Accept"                data-endpoint="POSTapi-v2-reports-add"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-PUTapi-v2-reports-update--id-">PUT api/v2/reports/update/{id}</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-PUTapi-v2-reports-update--id-">
<blockquote>Requête d&#039;exemple:</blockquote>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://sp1-api.test/api/v2/reports/update/facilis';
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
    "http://sp1-api.test/api/v2/reports/update/facilis" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/v2/reports/update/facilis"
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

url = 'http://sp1-api.test/api/v2/reports/update/facilis'
headers = {
  'Authorization': 'Bearer {VOTRE_TOKEN}',
  'Content-Type': 'application/json',
  'Accept': 'application/json'
}

response = requests.request('PUT', url, headers=headers)
response.json()</code></pre></div>

</span>

<span id="example-responses-PUTapi-v2-reports-update--id-">
</span>
<span id="execution-results-PUTapi-v2-reports-update--id-" hidden>
    <blockquote>Réponse reçue<span
                id="execution-response-status-PUTapi-v2-reports-update--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-v2-reports-update--id-"
      data-empty-response-text="<Réponse vide>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-v2-reports-update--id-" hidden>
    <blockquote>Échec de la requête avec une erreur:</blockquote>
    <pre><code id="execution-error-message-PUTapi-v2-reports-update--id-">

Conseil : Vérifiez que vous êtes correctement connecté au réseau. Si vous êtes le mainteneur de cette API, vérifiez que votre API est en cours d&#039;exécution et que vous avez activé CORS. Vous pouvez vérifier la console des outils de développement pour obtenir des informations de débogage.</code></pre>
</span>
<form id="form-PUTapi-v2-reports-update--id-" data-method="PUT"
      data-path="api/v2/reports/update/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-v1-reports-update--id-', this);">
    <h3>
        Requête&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-v2-reports-update--id-"
                    onclick="tryItOut('PUTapi-v1-reports-update--id-');">Essayez-le ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-v2-reports-update--id-"
                    onclick="cancelTryOut('PUTapi-v1-reports-update--id-');" hidden>Annuler 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-v2-reports-update--id-"
                    data-initial-text="Envoyer la requête ✈️"
                    data-loading-text="⏱ Envoi en cours..."
                    hidden>Envoyer la requête ✈️
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/v2/reports/update/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>En-têtes</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-v2-reports-update--id-"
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
                              name="Content-Type"                data-endpoint="PUTapi-v2-reports-update--id-"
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
                              name="Accept"                data-endpoint="PUTapi-v2-reports-update--id-"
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
                              name="id"                data-endpoint="PUTapi-v2-reports-update--id-"
               value="facilis"
               data-component="url">
    <br>
<p>The ID of the update. Example: <code>facilis</code></p>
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
$url = 'http://sp1-api.test/api/Wy';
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
    --get "http://sp1-api.test/api/Wy" \
    --header "Authorization: Bearer {VOTRE_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://sp1-api.test/api/Wy"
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

url = 'http://sp1-api.test/api/Wy'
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
            &quot;original_uri&quot;: &quot;api/Wy&quot;,
            &quot;decoded_uri&quot;: &quot;api/Wy&quot;
        },
        &quot;suggestions&quot;: [
            &quot;Verify the endpoint URL&quot;,
            &quot;Check API documentation&quot;,
            &quot;Confirm HTTP method is correct&quot;
        ],
        &quot;support_links&quot;: {
            &quot;documentation&quot;: &quot;http://sp1-api.test/docs&quot;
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
               value="Wy"
               data-component="url">
    <br>
<p>Example: <code>Wy</code></p>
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
