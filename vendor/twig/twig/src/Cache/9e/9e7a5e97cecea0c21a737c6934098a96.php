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

/* Job/List.twig */
class __TwigTemplate_55fd97bfff9a7b63c3ce3be6d297eddb extends Template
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
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createJob'\">Créer</button>
    <button type=\"button\" class=\"standardButton btn-assign w-150px\" onclick=\"window.location.href='assignTech'\">Affectations</button>

    <div class=\"container\" style=\"max-width: 500px;\">
        ";
        // line 8
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 9
            yield "            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                ";
            // line 10
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield "
            </div>
        ";
        }
        // line 13
        yield "        ";
        if (array_key_exists("NbDelete", $context)) {
            // line 14
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                - ";
            // line 15
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbDelete"] ?? null), "html", null, true);
            yield " enregistrement supprimé -
            </div>
        ";
        }
        // line 18
        yield "    </div>
    <br>
    <div class=\"table-responsive\">
        <table class=\"table table-striped table-hover align-middle\">
            <thead>
            <tr>
                <th> Titre </th>
                <th class=\"d-none d-md-table-cell\"> Titre Parent </th>
                <th> Projet </th>
                <th class=\"d-none d-md-table-cell\"> Description </th>
                <th> Statut </th>
                <th class=\"d-none d-md-table-cell\"> Priorité </th>
                <th> Date début </th>
                <th class=\"d-none d-md-table-cell\"> Échéance </th>
                <th> Clôture </th>
                <th class=\"text-center\"> Actions </th>
            </tr>
            </thead>
            <tbody>
            ";
        // line 37
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TJobTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentJob"]) {
            // line 38
            yield "                <tr onclick=\"window.location.href='readJob?Pk=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 38), "html", null, true);
            yield "'\" style=\"cursor: pointer;\">
                    <td> ";
            // line 39
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Titre", [], "method", false, false, false, 39), "html", null, true);
            yield " </td>
                    <td class=\"d-none d-md-table-cell\">
                        ";
            // line 41
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["TJobTwig"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["Job"]) {
                // line 42
                yield "                            ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["Job"], "get_Pk", [], "method", false, false, false, 42) == CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Parent", [], "method", false, false, false, 42))) {
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["Job"], "get_Titre", [], "method", false, false, false, 42), "html", null, true);
                }
                // line 43
                yield "                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['Job'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 44
            yield "                    </td>
                    <td>
                        ";
            // line 46
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["TProjetTwig"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["Projet"]) {
                // line 47
                yield "                            ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["Projet"], "get_Pk", [], "method", false, false, false, 47) == CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Fk_Projet", [], "method", false, false, false, 47))) {
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["Projet"], "get_Ident", [], "method", false, false, false, 47), "html", null, true);
                }
                // line 48
                yield "                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['Projet'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 49
            yield "                    </td>
                    <td class=\"d-none d-md-table-cell\"> ";
            // line 50
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Descr", [], "method", false, false, false, 50), "html", null, true);
            yield " </td>
                    <td> ";
            // line 51
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Statut", [], "method", false, false, false, 51), "html", null, true);
            yield " </td>
                    <td class=\"d-none d-md-table-cell text-center\"> ";
            // line 52
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Prior", [], "method", false, false, false, 52), "html", null, true);
            yield " </td>
                    <td> ";
            // line 53
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Dstart", [], "method", false, false, false, 53), "html", null, true);
            yield " </td>
                    <td class=\"d-none d-md-table-cell\"> ";
            // line 54
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Dech", [], "method", false, false, false, 54), "html", null, true);
            yield " </td>
                    <td> ";
            // line 55
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_DClot", [], "method", false, false, false, 55), "html", null, true);
            yield " </td>
                    <td>
                        <div class=\"d-flex flex-column flex-md-row gap-1 justify-content-center\">
                            <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateJob?Pk=";
            // line 58
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 58), "html", null, true);
            yield "'\">Modifier</button>
                            <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteJob?Pk=";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 59), "html", null, true);
            yield "'\">Supprimer</button>
                        </div>
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentJob'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 64
        yield "            </tbody>
        </table>
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Job/List.twig";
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
        return array (  201 => 64,  190 => 59,  186 => 58,  180 => 55,  176 => 54,  172 => 53,  168 => 52,  164 => 51,  160 => 50,  157 => 49,  151 => 48,  146 => 47,  142 => 46,  138 => 44,  132 => 43,  127 => 42,  123 => 41,  118 => 39,  113 => 38,  109 => 37,  88 => 18,  82 => 15,  79 => 14,  76 => 13,  70 => 10,  67 => 9,  65 => 8,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createJob'\">Créer</button>
    <button type=\"button\" class=\"standardButton btn-assign w-150px\" onclick=\"window.location.href='assignTech'\">Affectations</button>

    <div class=\"container\" style=\"max-width: 500px;\">
        {% if ErrorMess %}
            <div class=\"alert alert-danger py-1 px-2 small\" role=\"alert\">
                {{ ErrorMess }}
            </div>
        {% endif %}
        {% if NbDelete is defined %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                - {{ NbDelete }} enregistrement supprimé -
            </div>
        {% endif %}
    </div>
    <br>
    <div class=\"table-responsive\">
        <table class=\"table table-striped table-hover align-middle\">
            <thead>
            <tr>
                <th> Titre </th>
                <th class=\"d-none d-md-table-cell\"> Titre Parent </th>
                <th> Projet </th>
                <th class=\"d-none d-md-table-cell\"> Description </th>
                <th> Statut </th>
                <th class=\"d-none d-md-table-cell\"> Priorité </th>
                <th> Date début </th>
                <th class=\"d-none d-md-table-cell\"> Échéance </th>
                <th> Clôture </th>
                <th class=\"text-center\"> Actions </th>
            </tr>
            </thead>
            <tbody>
            {% for CurrentJob in TJobTwig %}
                <tr onclick=\"window.location.href='readJob?Pk={{ CurrentJob.get_Pk() }}'\" style=\"cursor: pointer;\">
                    <td> {{ CurrentJob.get_Titre() }} </td>
                    <td class=\"d-none d-md-table-cell\">
                        {% for Job in TJobTwig %}
                            {% if Job.get_Pk() == CurrentJob.get_Parent() %}{{ Job.get_Titre() }}{% endif %}
                        {% endfor %}
                    </td>
                    <td>
                        {% for Projet in TProjetTwig %}
                            {% if Projet.get_Pk() == CurrentJob.get_Fk_Projet() %}{{ Projet.get_Ident() }}{% endif %}
                        {% endfor %}
                    </td>
                    <td class=\"d-none d-md-table-cell\"> {{ CurrentJob.get_Descr() }} </td>
                    <td> {{ CurrentJob.get_Statut() }} </td>
                    <td class=\"d-none d-md-table-cell text-center\"> {{ CurrentJob.get_Prior() }} </td>
                    <td> {{ CurrentJob.get_Dstart() }} </td>
                    <td class=\"d-none d-md-table-cell\"> {{ CurrentJob.get_Dech() }} </td>
                    <td> {{ CurrentJob.get_DClot() }} </td>
                    <td>
                        <div class=\"d-flex flex-column flex-md-row gap-1 justify-content-center\">
                            <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateJob?Pk={{ CurrentJob.get_Pk() }}'\">Modifier</button>
                            <button type=\"button\" class=\"standardButton btn-delete\" onclick=\"event.stopPropagation(); window.location.href='deleteJob?Pk={{ CurrentJob.get_Pk() }}'\">Supprimer</button>
                        </div>
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>
    </div>
{% endblock %}", "Job/List.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Job\\List.twig");
    }
}
