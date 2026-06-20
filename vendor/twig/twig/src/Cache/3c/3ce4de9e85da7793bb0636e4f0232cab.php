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

/* User/Read.twig */
class __TwigTemplate_71cf27b64a12db1a936db998a8b3d089 extends Template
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

        $this->blocks = [
            'content' => [$this, 'block_content'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "Base.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $this->parent = $this->load("Base.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 3
        yield "    <br>
    <div class=\"d-flex justify-content-center\">
        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Login </th>
                <td> ";
        // line 8
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pUserTwig"] ?? null), "get_Login", [], "method", false, false, false, 8), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Statut </th>
                <td> ";
        // line 12
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pUserTwig"] ?? null), "get_Statut", [], "method", false, false, false, 12), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Actif </th>
                <td>
                    ";
        // line 17
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["pUserTwig"] ?? null), "get_Actif", [], "method", false, false, false, 17)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 18
            yield "                        <span class=\"badge text-bg-success\">Oui</span>
                    ";
        } else {
            // line 20
            yield "                        <span class=\"badge text-bg-secondary\">Non</span>
                    ";
        }
        // line 22
        yield "                </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listUser'\">
    </div>
    <br><br>
    ";
        // line 31
        if (array_key_exists("NbUpdate", $context)) {
            // line 32
            yield "        <p class=\"text-center\"> - ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbUpdate"] ?? null), "html", null, true);
            yield " enregistrement mis à jour - </p>
    ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/Read.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  103 => 32,  101 => 31,  90 => 22,  86 => 20,  82 => 18,  80 => 17,  72 => 12,  65 => 8,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <div class=\"d-flex justify-content-center\">
        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Login </th>
                <td> {{ pUserTwig.get_Login() }} </td>
            </tr>
            <tr>
                <th> Statut </th>
                <td> {{ pUserTwig.get_Statut() }} </td>
            </tr>
            <tr>
                <th> Actif </th>
                <td>
                    {% if pUserTwig.get_Actif() %}
                        <span class=\"badge text-bg-success\">Oui</span>
                    {% else %}
                        <span class=\"badge text-bg-secondary\">Non</span>
                    {% endif %}
                </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listUser'\">
    </div>
    <br><br>
    {% if NbUpdate is defined %}
        <p class=\"text-center\"> - {{ NbUpdate }} enregistrement mis à jour - </p>
    {% endif %}
{% endblock %}", "User/Read.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\User\\Read.twig");
    }
}
