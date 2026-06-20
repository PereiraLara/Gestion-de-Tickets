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

/* Job/Read.twig */
class __TwigTemplate_c227615cbb9a9021cea8fd31835a72cb extends Template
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
    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 5
        if (array_key_exists("NbUpdate", $context)) {
            // line 6
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Enregistrement mis à jour - </p>
            </div>
        ";
        }
        // line 10
        yield "    </div>

    <div class=\"d-flex justify-content-center\">
        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Titre </th>
                <td> ";
        // line 16
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Titre", [], "method", false, false, false, 16), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Description </th>
                <td> ";
        // line 20
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Descr", [], "method", false, false, false, 20), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Statut </th>
                <td> ";
        // line 24
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Statut", [], "method", false, false, false, 24), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Priorité </th>
                <td> ";
        // line 28
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Prior", [], "method", false, false, false, 28), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Date Début </th>
                <td> ";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Dstart", [], "method", false, false, false, 32), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Date d'échéance </th>
                <td> ";
        // line 36
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Dech", [], "method", false, false, false, 36), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Date Clôture </th>
                <td> ";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_DClot", [], "method", false, false, false, 40), "html", null, true);
        yield " </td>
            </tr>
            <tr>
                <th> Projet </th>
                <td>
                    ";
        // line 45
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TProjetTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentProjet"]) {
            // line 46
            yield "                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 46) == CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Fk_Projet", [], "method", false, false, false, 46))) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Ident", [], "method", false, false, false, 46), "html", null, true);
            }
            // line 47
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentProjet'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 48
        yield "                </td>
            </tr>
            <tr>
                <th> Job parent </th>
                <td>
                    ";
        // line 53
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TJobTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentJob"]) {
            // line 54
            yield "                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 54) == CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Parent", [], "method", false, false, false, 54))) {
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Titre", [], "method", false, false, false, 54), "html", null, true);
            }
            // line 55
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentJob'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 56
        yield "                </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
        <input type=\"button\" value=\"Techniciens\" class=\"btn btn-assign-light mb-3 mx-2\" onclick=\"window.location.href='listTechJob?Pk=";
        // line 63
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Pk", [], "method", false, false, false, 63), "html", null, true);
        yield "'\">
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Job/Read.twig";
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
        return array (  174 => 63,  165 => 56,  159 => 55,  154 => 54,  150 => 53,  143 => 48,  137 => 47,  132 => 46,  128 => 45,  120 => 40,  113 => 36,  106 => 32,  99 => 28,  92 => 24,  85 => 20,  78 => 16,  70 => 10,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>
    <div class=\"container\" style=\"max-width: 500px;\">
        {% if NbUpdate is defined %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                <p> - Enregistrement mis à jour - </p>
            </div>
        {% endif %}
    </div>

    <div class=\"d-flex justify-content-center\">
        <table class=\"table table-striped\" style=\"max-width: 500px;\">
            <tr>
                <th> Titre </th>
                <td> {{ pJobTwig.get_Titre() }} </td>
            </tr>
            <tr>
                <th> Description </th>
                <td> {{ pJobTwig.get_Descr() }} </td>
            </tr>
            <tr>
                <th> Statut </th>
                <td> {{ pJobTwig.get_Statut() }} </td>
            </tr>
            <tr>
                <th> Priorité </th>
                <td> {{ pJobTwig.get_Prior() }} </td>
            </tr>
            <tr>
                <th> Date Début </th>
                <td> {{ pJobTwig.get_Dstart() }} </td>
            </tr>
            <tr>
                <th> Date d'échéance </th>
                <td> {{ pJobTwig.get_Dech() }} </td>
            </tr>
            <tr>
                <th> Date Clôture </th>
                <td> {{ pJobTwig.get_DClot() }} </td>
            </tr>
            <tr>
                <th> Projet </th>
                <td>
                    {% for CurrentProjet in TProjetTwig %}
                        {% if CurrentProjet.get_Pk() == pJobTwig.get_Fk_Projet() %}{{ CurrentProjet.get_Ident() }}{% endif %}
                    {% endfor %}
                </td>
            </tr>
            <tr>
                <th> Job parent </th>
                <td>
                    {% for CurrentJob in TJobTwig %}
                        {% if CurrentJob.get_Pk() == pJobTwig.get_Parent() %}{{ CurrentJob.get_Titre() }}{% endif %}
                    {% endfor %}
                </td>
            </tr>
        </table>
    </div>

    <div class=\"d-flex justify-content-center\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
        <input type=\"button\" value=\"Techniciens\" class=\"btn btn-assign-light mb-3 mx-2\" onclick=\"window.location.href='listTechJob?Pk={{ pJobTwig.get_Pk() }}'\">
    </div>
{% endblock %}", "Job/Read.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Job\\Read.twig");
    }
}
