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

/* Tech/AssignFonctions.twig */
class __TwigTemplate_ca047096ea22088b8083a2263379f110 extends Template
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
    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 5
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 6
            yield "            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                ";
            // line 7
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 10
        yield "        ";
        if ((($tmp = ($context["FokAssign"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Affectations mises à jour - </p>
            </div>
        ";
        }
        // line 15
        yield "    </div>
    <br>

    <div class=\"d-flex justify-content-center\">
        <form method=\"get\" class=\"container\" style=\"max-width: 500px;\" id=\"TechSelectForm\">
            <div class=\"mb-3\">
                <label for=\"Pk\" class=\"form-label\"> Tech </label>
                <select name=\"Pk\" id=\"Pk\" class=\"form-select\" onchange=\"document.getElementById('TechSelectForm').submit()\">
                    <option value=\"\"> -- Choisir un tech -- </option>
                    ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TTechTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentTech"]) {
            // line 25
            yield "                        ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Actif", [], "method", false, false, false, 25)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 26
                yield "                        <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 26), "html", null, true);
                yield "\" ";
                if ((($context["pTechTwig"] ?? null) && (CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 26) == CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Pk", [], "method", false, false, false, 26)))) {
                    yield "selected";
                }
                yield ">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Nom", [], "method", false, false, false, 26), "html", null, true);
                yield " ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pren", [], "method", false, false, false, 26), "html", null, true);
                yield "</option>
                        ";
            }
            // line 28
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentTech'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 29
        yield "                </select>
            </div>
        </form>
    </div>

    <div class=\"d-flex justify-content-center\">
        <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
            ";
        // line 36
        if ((($tmp = ($context["pTechTwig"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "                <fieldset>
                    <legend> Affectation fonctions : ";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pTechTwig"] ?? null), "get_Nom", [], "method", false, false, false, 38), "html", null, true);
            yield " </legend>
                    <br>
                    ";
            // line 40
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["TFonctionsTwig"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["CurrentFonctions"]) {
                // line 41
                yield "                            <div class=\"form-check mb-2\">
                                <input type=\"checkbox\" name=\"Fonctions[]\" id=\"Fonctions";
                // line 42
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonctions"], "get_Pk", [], "method", false, false, false, 42), "html", null, true);
                yield "\"
                                       value=\"";
                // line 43
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonctions"], "get_Pk", [], "method", false, false, false, 43), "html", null, true);
                yield "\" class=\"form-check-input\"
                                       ";
                // line 44
                if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonctions"], "get_Pk", [], "method", false, false, false, 44), ($context["TAssignedFonctionsPks"] ?? null))) {
                    yield "checked";
                }
                yield ">
                                <label for=\"Fonctions";
                // line 45
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonctions"], "get_Pk", [], "method", false, false, false, 45), "html", null, true);
                yield "\" class=\"form-check-label\">
                                    ";
                // line 46
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonctions"], "get_Descr", [], "method", false, false, false, 46), "html", null, true);
                yield " Niveau: ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentFonctions"], "get_Niveau", [], "method", false, false, false, 46), "html", null, true);
                yield "
                                </label>
                            </div>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['CurrentFonctions'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 50
            yield "                </fieldset>

                <br>
                <input type=\"submit\" name=\"Valider\" value=\"Valider\" class=\"btn btn-primary mb-3\">
            ";
        }
        // line 55
        yield "            <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listTech'\">
        </form>
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Tech/AssignFonctions.twig";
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
        return array (  183 => 55,  176 => 50,  164 => 46,  160 => 45,  154 => 44,  150 => 43,  146 => 42,  143 => 41,  139 => 40,  134 => 38,  131 => 37,  129 => 36,  120 => 29,  114 => 28,  100 => 26,  97 => 25,  93 => 24,  82 => 15,  76 => 11,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <div class=\"container\" style=\"max-width: 500px;\">
        {% if ErrorMess %}
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                {{ ErrorMess }}
            </div>
        {% endif %}
        {% if FokAssign  %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Affectations mises à jour - </p>
            </div>
        {% endif %}
    </div>
    <br>

    <div class=\"d-flex justify-content-center\">
        <form method=\"get\" class=\"container\" style=\"max-width: 500px;\" id=\"TechSelectForm\">
            <div class=\"mb-3\">
                <label for=\"Pk\" class=\"form-label\"> Tech </label>
                <select name=\"Pk\" id=\"Pk\" class=\"form-select\" onchange=\"document.getElementById('TechSelectForm').submit()\">
                    <option value=\"\"> -- Choisir un tech -- </option>
                    {% for CurrentTech in TTechTwig %}
                        {% if CurrentTech.get_Actif() %}
                        <option value=\"{{ CurrentTech.get_Pk() }}\" {% if pTechTwig and CurrentTech.get_Pk() == pTechTwig.get_Pk() %}selected{% endif %}>{{ CurrentTech.get_Nom() }} {{ CurrentTech.get_Pren() }}</option>
                        {% endif %}
                    {% endfor %}
                </select>
            </div>
        </form>
    </div>

    <div class=\"d-flex justify-content-center\">
        <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
            {% if pTechTwig %}
                <fieldset>
                    <legend> Affectation fonctions : {{ pTechTwig.get_Nom() }} </legend>
                    <br>
                    {% for CurrentFonctions in TFonctionsTwig %}
                            <div class=\"form-check mb-2\">
                                <input type=\"checkbox\" name=\"Fonctions[]\" id=\"Fonctions{{ CurrentFonctions.get_Pk() }}\"
                                       value=\"{{ CurrentFonctions.get_Pk() }}\" class=\"form-check-input\"
                                       {% if CurrentFonctions.get_Pk() in TAssignedFonctionsPks %}checked{% endif %}>
                                <label for=\"Fonctions{{ CurrentFonctions.get_Pk() }}\" class=\"form-check-label\">
                                    {{ CurrentFonctions.get_Descr() }} Niveau: {{ CurrentFonctions.get_Niveau() }}
                                </label>
                            </div>
                    {% endfor %}
                </fieldset>

                <br>
                <input type=\"submit\" name=\"Valider\" value=\"Valider\" class=\"btn btn-primary mb-3\">
            {% endif %}
            <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listTech'\">
        </form>
    </div>
{% endblock %}", "Tech/AssignFonctions.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Tech\\AssignFonctions.twig");
    }
}
