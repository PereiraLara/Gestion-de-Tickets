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

/* User/List.twig */
class __TwigTemplate_61656b188fecbcf258cf7a6ffaf900ec extends Template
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
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createUser'\">Créer</button>
    <br>
    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Login </th>
            <th> Statut </th>
            <th> Actif </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TUserTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentUser"]) {
            // line 17
            yield "            <tr onclick=\"window.location.href='readUser?Pk=";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentUser"], "get_Pk", [], "method", false, false, false, 17), "html", null, true);
            yield "'\" style=\"cursor: pointer;\">
                <td> ";
            // line 18
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentUser"], "get_Login", [], "method", false, false, false, 18), "html", null, true);
            yield " </td>
                <td> ";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentUser"], "get_Statut", [], "method", false, false, false, 19), "html", null, true);
            yield " </td>
                <td>
                    ";
            // line 21
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["CurrentUser"], "get_Actif", [], "method", false, false, false, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 22
                yield "                        <span class=\"badge text-bg-success\">Oui</span>
                    ";
            } else {
                // line 24
                yield "                        <span class=\"badge text-bg-secondary\">Non</span>
                    ";
            }
            // line 26
            yield "                </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateUser?Pk=";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentUser"], "get_Pk", [], "method", false, false, false, 28), "html", null, true);
            yield "'\">Modifier</button>
                </td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentUser'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 32
        yield "        </tbody>
    </table>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/List.twig";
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
        return array (  115 => 32,  105 => 28,  101 => 26,  97 => 24,  93 => 22,  91 => 21,  86 => 19,  82 => 18,  77 => 17,  73 => 16,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br>
    <button type=\"button\" class=\"standardButton btn-create\" onclick=\"window.location.href='createUser'\">Créer</button>
    <br>
    <table class=\"table table-striped table-hover align-middle\">
        <thead>
        <tr>
            <th> Login </th>
            <th> Statut </th>
            <th> Actif </th>
            <th class=\"text-center\"> Actions </th>
        </tr>
        </thead>
        <tbody>
        {% for CurrentUser in TUserTwig %}
            <tr onclick=\"window.location.href='readUser?Pk={{ CurrentUser.get_Pk() }}'\" style=\"cursor: pointer;\">
                <td> {{ CurrentUser.get_Login() }} </td>
                <td> {{ CurrentUser.get_Statut() }} </td>
                <td>
                    {% if CurrentUser.get_Actif() %}
                        <span class=\"badge text-bg-success\">Oui</span>
                    {% else %}
                        <span class=\"badge text-bg-secondary\">Non</span>
                    {% endif %}
                </td>
                <td class=\"text-center\">
                    <button type=\"button\" class=\"standardButton btn-edit\" onclick=\"event.stopPropagation(); window.location.href='updateUser?Pk={{ CurrentUser.get_Pk() }}'\">Modifier</button>
                </td>
            </tr>
        {% endfor %}
        </tbody>
    </table>
{% endblock %}", "User/List.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\User\\List.twig");
    }
}
