<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* Base.twig */
class __TwigTemplate_bd462e8a27e242f362b80171c4edd152 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'head' => [$this, 'block_head'],
            'title' => [$this, 'block_title'],
            'th1' => [$this, 'block_th1'],
            'menu' => [$this, 'block_menu'],
            'NavBar' => [$this, 'block_NavBar'],
            'content' => [$this, 'block_content'],
            'footer' => [$this, 'block_footer'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "<!doctype html>
<html lang=\"fr\">
    <head>
        <meta charset=\"UTF-8\">
        <meta name=\"viewport\"
              content=\"width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0\">
        <meta http-equiv=\"X-UA-Compatible\" content=\"ie=edge\">
        <link href=\"/MVC2526B/Insert/css/bootstrap.min.css\" rel=\"stylesheet\">
        <link href=\"/MVC2526B/Insert/css/MVC2526B.css\" rel=\"stylesheet\">
        <script src=\"/MVC2526B/Insert/js/bootstrap.bundle.min.js\"></script>
        <script src=\"/MVC2526B/Insert/js/MVC2526B.js\"></script>
        ";
        // line 12
        yield from $this->unwrap()->yieldBlock('head', $context, $blocks);
        // line 15
        yield "    </head>
    <body>
        <h1> ";
        // line 17
        yield from $this->unwrap()->yieldBlock('th1', $context, $blocks);
        yield " </h1>
        <h2> ";
        // line 18
        yield from $this->unwrap()->yieldBlock('menu', $context, $blocks);
        yield " </h2>
        ";
        // line 19
        yield from $this->unwrap()->yieldBlock('NavBar', $context, $blocks);
        // line 51
        yield "
        <div>
            <ul>
                <li> <a href=\"index.php\"> Accueil </a> </li>
                <li> <a href=\"createAdr\"> Création d'adresse </a> </li>
                <li> <a href=\"readAdr\"> Listing des adresses </a> </li>
                <li> <a href=\"createUser\"> Création utilisateur </a> </li>
                <li> <a href=\"connectUser\"> Connexion </a> </li>
                <li> <a href=\"deconnectUser\"> Déconnexion </a> </li>
            </ul>
        </div>

        ";
        // line 63
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 64
        yield "
    </body>
    <footer>
        ";
        // line 67
        yield from $this->unwrap()->yieldBlock('footer', $context, $blocks);
        // line 70
        yield "    </footer>
</html>";
        yield from [];
    }

    // line 12
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_head(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 13
        yield "            <title> ";
        yield from $this->unwrap()->yieldBlock('title', $context, $blocks);
        yield " </title>
        ";
        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " ";
        yield from [];
    }

    // line 17
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " GESTION DES ADRESSES ";
        yield from [];
    }

    // line 18
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_menu(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " Menu ";
        yield from [];
    }

    // line 19
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_NavBar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 20
        yield "        <nav class=\"navbar navbar-expand-lg bg-body-tertiary\">
            <div class=\"container-fluid\">
                <a class=\"navbar-brand\" href=\"#\">Menu</a>
                <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\" aria-controls=\"navbarNav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                    <span class=\"navbar-toggler-icon\"></span>
                </button>
                <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                    <ul class=\"navbar-nav\">
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 29
        if ((($context["PgAct"] ?? null) == "index.php")) {
            yield " active ";
        }
        yield "\" aria-current=\"page\" href=\"index.php\" onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">Accueil</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 32
        if ((($context["PgAct"] ?? null) == "createAdr")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"createAdr\">Création d'adresse</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 35
        if ((($context["PgAct"] ?? null) == "readAdr")) {
            yield " active ";
        }
        yield "\" href=\"readAdr\">Listing des adresses</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 38
        if ((($context["PgAct"] ?? null) == "createUser")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"createUser\">Création utilisateur</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 41
        if ((($context["PgAct"] ?? null) == "connectUser")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp = ($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"connectUser\">Connexion</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 44
        if ((($context["PgAct"] ?? null) == "deconnectUser")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"deconnectUser\">Déconnexion</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        ";
        yield from [];
    }

    // line 63
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " ";
        yield from [];
    }

    // line 67
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 68
        yield "            ";
        if ((($tmp = ($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " <br><br> Utilisateur connecté : ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["ConnectedUser"] ?? null), "get_Nom", [], "method", false, false, false, 68), "html", null, true);
            yield " ";
        }
        // line 69
        yield "        ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Base.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  267 => 69,  260 => 68,  253 => 67,  242 => 63,  224 => 44,  212 => 41,  200 => 38,  192 => 35,  180 => 32,  172 => 29,  161 => 20,  154 => 19,  143 => 18,  132 => 17,  114 => 13,  107 => 12,  101 => 70,  99 => 67,  94 => 64,  92 => 63,  78 => 51,  76 => 19,  72 => 18,  68 => 17,  64 => 15,  62 => 12,  49 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!doctype html>
<html lang=\"fr\">
    <head>
        <meta charset=\"UTF-8\">
        <meta name=\"viewport\"
              content=\"width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0\">
        <meta http-equiv=\"X-UA-Compatible\" content=\"ie=edge\">
        <link href=\"/MVC2526B/Insert/css/bootstrap.min.css\" rel=\"stylesheet\">
        <link href=\"/MVC2526B/Insert/css/MVC2526B.css\" rel=\"stylesheet\">
        <script src=\"/MVC2526B/Insert/js/bootstrap.bundle.min.js\"></script>
        <script src=\"/MVC2526B/Insert/js/MVC2526B.js\"></script>
        {% block head %}
            <title> {% block title %} {% endblock %} </title>
        {% endblock %}
    </head>
    <body>
        <h1> {% block th1 %} GESTION DES ADRESSES {% endblock %} </h1>
        <h2> {% block menu %} Menu {% endblock %} </h2>
        {% block NavBar %}
        <nav class=\"navbar navbar-expand-lg bg-body-tertiary\">
            <div class=\"container-fluid\">
                <a class=\"navbar-brand\" href=\"#\">Menu</a>
                <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\" aria-controls=\"navbarNav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                    <span class=\"navbar-toggler-icon\"></span>
                </button>
                <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                    <ul class=\"navbar-nav\">
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"index.php\" %} active {% endif %}\" aria-current=\"page\" href=\"index.php\" onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">Accueil</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"createAdr\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"createAdr\">Création d'adresse</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"readAdr\" %} active {% endif %}\" href=\"readAdr\">Listing des adresses</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"createUser\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"createUser\">Création utilisateur</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"connectUser\" %} active {% endif %} {% if ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"connectUser\">Connexion</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"deconnectUser\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"deconnectUser\">Déconnexion</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        {% endblock %}

        <div>
            <ul>
                <li> <a href=\"index.php\"> Accueil </a> </li>
                <li> <a href=\"createAdr\"> Création d'adresse </a> </li>
                <li> <a href=\"readAdr\"> Listing des adresses </a> </li>
                <li> <a href=\"createUser\"> Création utilisateur </a> </li>
                <li> <a href=\"connectUser\"> Connexion </a> </li>
                <li> <a href=\"deconnectUser\"> Déconnexion </a> </li>
            </ul>
        </div>

        {% block content %} {% endblock %}

    </body>
    <footer>
        {% block footer %}
            {% if ConnectedUser %} <br><br> Utilisateur connecté : {{ ConnectedUser.get_Nom() }} {% endif %}
        {% endblock %}
    </footer>
</html>", "Base.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\Base.twig");
    }
}
