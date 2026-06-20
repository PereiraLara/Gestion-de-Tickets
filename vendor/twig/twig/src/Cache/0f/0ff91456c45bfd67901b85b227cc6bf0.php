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
class __TwigTemplate_246e151610070e97b06d0ee4a60ceb1d extends Template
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
            'NavBar' => [$this, 'block_NavBar'],
            'content' => [$this, 'block_content'],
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
        <link href=\"/PEREILAR/Insert/css/bootstrap.min.css\" rel=\"stylesheet\">
        <link href=\"/PEREILAR/Insert/css/PEREILAR.css\" rel=\"stylesheet\">
        <script src=\"/PEREILAR/Insert/js/bootstrap.bundle.min.js\"></script>
        <script src=\"/PEREILAR/Insert/js/PEREILAR.js\"></script>
";
        // line 15
        yield "    </head>
    <body>
        ";
        // line 17
        yield from $this->unwrap()->yieldBlock('NavBar', $context, $blocks);
        // line 56
        yield "
        ";
        // line 57
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 58
        yield "
    </body>
</html>";
        yield from [];
    }

    // line 17
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_NavBar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 18
        yield "        <nav class=\"navbar navbar-expand-lg bg-body-tertiary\">
            <div class=\"container-fluid\">
                <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\" aria-controls=\"navbarNav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                    <span class=\"navbar-toggler-icon\"></span>
                </button>
                <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                    <ul class=\"navbar-nav\">
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 26
        if ((($context["PgAct"] ?? null) == "index.php")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"index.php\" onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">Accueil</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 29
        if ((($context["PgAct"] ?? null) == "listJob")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"listJob\">Tickets</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 32
        if ((($context["PgAct"] ?? null) == "listTech")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"listTech\">Techniciens</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 35
        if ((($context["PgAct"] ?? null) == "listProjet")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"listProjet\">Projets</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 38
        if ((($context["PgAct"] ?? null) == "listFonctions")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"listFonctions\">Fonctions</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 41
        if ((($context["PgAct"] ?? null) == "listUser")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\" href=\"listUser\">Utilisateurs</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link ";
        // line 44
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
        // line 47
        if ((($context["PgAct"] ?? null) == "deconnectUser")) {
            yield " active ";
        }
        yield " ";
        if ((($tmp =  !($context["ConnectedUser"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " disabled\" aria-disabled=\"true ";
        }
        yield "\"
                               href=\"deconnectUser\"
                                   onclick=\"return confirm('Voulez-vous vraiment vous déconnecter ?')\">Quitter</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        ";
        yield from [];
    }

    // line 57
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " ";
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
        return array (  196 => 57,  176 => 47,  164 => 44,  152 => 41,  140 => 38,  128 => 35,  116 => 32,  104 => 29,  92 => 26,  82 => 18,  75 => 17,  68 => 58,  66 => 57,  63 => 56,  61 => 17,  57 => 15,  44 => 1,);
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
        <link href=\"/PEREILAR/Insert/css/bootstrap.min.css\" rel=\"stylesheet\">
        <link href=\"/PEREILAR/Insert/css/PEREILAR.css\" rel=\"stylesheet\">
        <script src=\"/PEREILAR/Insert/js/bootstrap.bundle.min.js\"></script>
        <script src=\"/PEREILAR/Insert/js/PEREILAR.js\"></script>
{#        {% block head %}#}
{#            <title> {% block title %} {% endblock %} </title>#}
{#        {% endblock %}#}
    </head>
    <body>
        {% block NavBar %}
        <nav class=\"navbar navbar-expand-lg bg-body-tertiary\">
            <div class=\"container-fluid\">
                <button class=\"navbar-toggler\" type=\"button\" data-bs-toggle=\"collapse\" data-bs-target=\"#navbarNav\" aria-controls=\"navbarNav\" aria-expanded=\"false\" aria-label=\"Toggle navigation\">
                    <span class=\"navbar-toggler-icon\"></span>
                </button>
                <div class=\"collapse navbar-collapse\" id=\"navbarNav\">
                    <ul class=\"navbar-nav\">
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"index.php\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"index.php\" onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">Accueil</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"listJob\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"listJob\">Tickets</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"listTech\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"listTech\">Techniciens</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"listProjet\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"listProjet\">Projets</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"listFonctions\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"listFonctions\">Fonctions</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"listUser\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"listUser\">Utilisateurs</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"connectUser\" %} active {% endif %} {% if ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\" href=\"connectUser\">Connexion</a>
                        </li>
                        <li class=\"nav-item\">
                            <a class=\"nav-link {% if PgAct == \"deconnectUser\" %} active {% endif %} {% if not ConnectedUser %} disabled\" aria-disabled=\"true {% endif %}\"
                               href=\"deconnectUser\"
                                   onclick=\"return confirm('Voulez-vous vraiment vous déconnecter ?')\">Quitter</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        {% endblock %}

        {% block content %} {% endblock %}

    </body>
</html>", "Base.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Base.twig");
    }
}
