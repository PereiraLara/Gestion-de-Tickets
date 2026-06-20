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

/* Job/AssignTech.twig */
class __TwigTemplate_9730a90c1eeb554e883908994ac11cc9 extends Template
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
        if ((($tmp = ($context["FokAssign"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 6
            yield "            <div class=\"alert alert-success py-1 px-2 small text-center\" role=\"alert\">
                Affectations mises à jour
            </div>
        ";
        }
        // line 10
        yield "    </div>
    <br>
    <div class=\"d-flex justify-content-center\">
        <form method=\"get\" class=\"container\" style=\"max-width: 500px;\" id=\"JobSelectForm\">
            <div class=\"mb-3\">
                <label for=\"Pk\" class=\"form-label\"> Ticket *</label>
                <select name=\"Pk\" id=\"Pk\" class=\"form-select\" onchange=\"document.getElementById('JobSelectForm').submit()\">
                    <option value=\"\"> -- Choisir un ticket -- </option>
                    ";
        // line 18
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TJobTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentJob"]) {
            // line 19
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 19), "html", null, true);
            yield "\" ";
            if ((($context["pJobTwig"] ?? null) && (CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 19) == CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Pk", [], "method", false, false, false, 19)))) {
                yield "selected";
            }
            yield ">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Titre", [], "method", false, false, false, 19), "html", null, true);
            yield "</option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentJob'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 21
        yield "                </select>
            </div>
        </form>
    </div>

        <div class=\"d-flex justify-content-center\">
            <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
                ";
        // line 28
        if ((($tmp = ($context["pJobTwig"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 29
            yield "                <fieldset>
                    <legend> Affectation techniciens : ";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Titre", [], "method", false, false, false, 30), "html", null, true);
            yield " </legend>
                    <br>
                    ";
            // line 32
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["TTechTwig"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["CurrentTech"]) {
                // line 33
                yield "                        ";
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Actif", [], "method", false, false, false, 33)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 34
                    yield "                        <div class=\"form-check mb-2\">
                            <input type=\"checkbox\" name=\"Techs[]\" id=\"Tech";
                    // line 35
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 35), "html", null, true);
                    yield "\"
                                   value=\"";
                    // line 36
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 36), "html", null, true);
                    yield "\" class=\"form-check-input\"
                                   ";
                    // line 37
                    if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 37), ($context["TAssignedTechPks"] ?? null))) {
                        yield "checked";
                    }
                    yield ">
                            <label for=\"Tech";
                    // line 38
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pk", [], "method", false, false, false, 38), "html", null, true);
                    yield "\" class=\"form-check-label\">
                                    ";
                    // line 39
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Nom", [], "method", false, false, false, 39), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentTech"], "get_Pren", [], "method", false, false, false, 39), "html", null, true);
                    yield "
                            </label>
                        </div>
                        ";
                }
                // line 43
                yield "                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['CurrentTech'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 44
            yield "                </fieldset>

                <br>
                <input type=\"submit\" name=\"Valider\" value=\"Valider\" class=\"btn btn-primary mb-3\">
                ";
        }
        // line 49
        yield "                <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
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
        return "Job/AssignTech.twig";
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
        return array (  168 => 49,  161 => 44,  155 => 43,  146 => 39,  142 => 38,  136 => 37,  132 => 36,  128 => 35,  125 => 34,  122 => 33,  118 => 32,  113 => 30,  110 => 29,  108 => 28,  99 => 21,  84 => 19,  80 => 18,  70 => 10,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <div class=\"container\" style=\"max-width: 500px;\">
        {% if FokAssign  %}
            <div class=\"alert alert-success py-1 px-2 small text-center\" role=\"alert\">
                Affectations mises à jour
            </div>
        {% endif %}
    </div>
    <br>
    <div class=\"d-flex justify-content-center\">
        <form method=\"get\" class=\"container\" style=\"max-width: 500px;\" id=\"JobSelectForm\">
            <div class=\"mb-3\">
                <label for=\"Pk\" class=\"form-label\"> Ticket *</label>
                <select name=\"Pk\" id=\"Pk\" class=\"form-select\" onchange=\"document.getElementById('JobSelectForm').submit()\">
                    <option value=\"\"> -- Choisir un ticket -- </option>
                    {% for CurrentJob in TJobTwig %}
                        <option value=\"{{ CurrentJob.get_Pk() }}\" {% if pJobTwig and CurrentJob.get_Pk() == pJobTwig.get_Pk() %}selected{% endif %}>{{ CurrentJob.get_Titre() }}</option>
                    {% endfor %}
                </select>
            </div>
        </form>
    </div>

        <div class=\"d-flex justify-content-center\">
            <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
                {% if pJobTwig %}
                <fieldset>
                    <legend> Affectation techniciens : {{ pJobTwig.get_Titre() }} </legend>
                    <br>
                    {% for CurrentTech in TTechTwig %}
                        {% if CurrentTech.get_Actif() %}
                        <div class=\"form-check mb-2\">
                            <input type=\"checkbox\" name=\"Techs[]\" id=\"Tech{{ CurrentTech.get_Pk() }}\"
                                   value=\"{{ CurrentTech.get_Pk() }}\" class=\"form-check-input\"
                                   {% if CurrentTech.get_Pk() in TAssignedTechPks %}checked{% endif %}>
                            <label for=\"Tech{{ CurrentTech.get_Pk() }}\" class=\"form-check-label\">
                                    {{ CurrentTech.get_Nom() }} {{ CurrentTech.get_Pren() }}
                            </label>
                        </div>
                        {% endif %}
                    {% endfor %}
                </fieldset>

                <br>
                <input type=\"submit\" name=\"Valider\" value=\"Valider\" class=\"btn btn-primary mb-3\">
                {% endif %}
                <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
            </form>
        </div>
{% endblock %}", "Job/AssignTech.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Job\\AssignTech.twig");
    }
}
