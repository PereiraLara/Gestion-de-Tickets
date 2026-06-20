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

/* Fonctions/Update.twig */
class __TwigTemplate_6489f3aef88c39c835cfbc16364857b4 extends Template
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
        yield "    <br><br>
    ";
        // line 4
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 5
            yield "        <div class=\"container\" style=\"max-width: 500px;\">
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                ";
            // line 7
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield "
            </div>
        </div>
    ";
        }
        // line 11
        yield "    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Modification fonction : ";
        // line 13
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Descr", [], "method", false, false, false, 13), "html", null, true);
        yield " </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description </label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\" required
                       value=\"";
        // line 18
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Descr", [], "method", false, false, false, 18), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Niveau\" class=\"form-label\"> Niveau </label>
                <select name=\"Niveau\" id=\"Niveau\" class=\"form-select\" required>
                    <option value=\"1\" ";
        // line 24
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Niveau", [], "method", false, false, false, 24) == 1)) {
            yield "selected";
        }
        yield ">1 - Basse</option>
                    <option value=\"2\" ";
        // line 25
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Niveau", [], "method", false, false, false, 25) == 2)) {
            yield "selected";
        }
        yield ">2 - Normale</option>
                    <option value=\"3\" ";
        // line 26
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Niveau", [], "method", false, false, false, 26) == 3)) {
            yield "selected";
        }
        yield ">3 - Haute</option>
                    <option value=\"4\" ";
        // line 27
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pFonctionsTwig"] ?? null), "get_Niveau", [], "method", false, false, false, 27) == 4)) {
            yield "selected";
        }
        yield ">4 - Urgente</option>
                </select>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listFonctions'\">
    </form>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Fonctions/Update.twig";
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
        return array (  113 => 27,  107 => 26,  101 => 25,  95 => 24,  86 => 18,  78 => 13,  74 => 11,  67 => 7,  63 => 5,  61 => 4,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>
    {% if ErrorMess %}
        <div class=\"container\" style=\"max-width: 500px;\">
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                {{ ErrorMess }}
            </div>
        </div>
    {% endif %}
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Modification fonction : {{ pFonctionsTwig.get_Descr() }} </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description </label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\" required
                       value=\"{{ pFonctionsTwig.get_Descr() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Niveau\" class=\"form-label\"> Niveau </label>
                <select name=\"Niveau\" id=\"Niveau\" class=\"form-select\" required>
                    <option value=\"1\" {% if pFonctionsTwig.get_Niveau() == 1 %}selected{% endif %}>1 - Basse</option>
                    <option value=\"2\" {% if pFonctionsTwig.get_Niveau() == 2 %}selected{% endif %}>2 - Normale</option>
                    <option value=\"3\" {% if pFonctionsTwig.get_Niveau() == 3 %}selected{% endif %}>3 - Haute</option>
                    <option value=\"4\" {% if pFonctionsTwig.get_Niveau() == 4 %}selected{% endif %}>4 - Urgente</option>
                </select>
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listFonctions'\">
    </form>
{% endblock %}", "Fonctions/Update.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Fonctions\\Update.twig");
    }
}
