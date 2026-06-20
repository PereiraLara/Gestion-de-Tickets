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

/* Home.twig */
class __TwigTemplate_7be4c7ed836b5a49d8856a8cdae83d17 extends Template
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
    <h2 class=\"text-center\">Statistiques actuelles</h2>
    <br>
    <div class=\"d-flex justify-content-center\">
        <div class=\"row g-3 text-center\" style=\"max-width: 700px; width: 100%;\">
            <div class=\"col-12 col-md-4\">
                <div class=\"card shadow-sm h-100\">
                    <div class=\"card-body\"
                         onclick=\"window.location.href='listTech'\"
                         style=\"cursor: pointer\"
                         onmouseover=\"this.style.backgroundColor='#e9ecef'\" onmouseout=\"this.style.backgroundColor=''\"
                    >
                        <h2 class=\"card-title display-5 fw-bold text-primary\">";
        // line 15
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbTech"] ?? null), "html", null, true);
        yield "</h2>
                        <p class=\"card-text text-muted\"> Techniciens </p>
                    </div>
                </div>
            </div>
            <div class=\"col-12 col-md-4\">
                <div class=\"card shadow-sm h-100\">
                    <div class=\"card-body\"
                         onclick=\"window.location.href='listJob'\"
                         style=\"cursor: pointer\"
                         onmouseover=\"this.style.backgroundColor='#e9ecef'\" onmouseout=\"this.style.backgroundColor=''\"
                    >
                        <h2 class=\"card-title display-5 fw-bold text-primary\">";
        // line 27
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbJob"] ?? null), "html", null, true);
        yield "</h2>
                        <p class=\"card-text text-muted\"> Tickets </p>
                    </div>
                </div>
            </div>
            <div class=\"col-12 col-md-4\">
                <div class=\"card shadow-sm h-100\">
                    <div class=\"card-body\"
                         onclick=\"window.location.href='listProjet'\"
                         style=\"cursor: pointer\"
                         onmouseover=\"this.style.backgroundColor='#e9ecef'\" onmouseout=\"this.style.backgroundColor=''\"
                    >
                        <h2 class=\"card-title display-5 fw-bold text-primary\">";
        // line 39
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["NbProjet"] ?? null), "html", null, true);
        yield "</h2>
                        <p class=\"card-text text-muted\"> Projets </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Home.twig";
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
        return array (  102 => 39,  87 => 27,  72 => 15,  58 => 3,  51 => 2,  40 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block content %}
    <br><br>
    <h2 class=\"text-center\">Statistiques actuelles</h2>
    <br>
    <div class=\"d-flex justify-content-center\">
        <div class=\"row g-3 text-center\" style=\"max-width: 700px; width: 100%;\">
            <div class=\"col-12 col-md-4\">
                <div class=\"card shadow-sm h-100\">
                    <div class=\"card-body\"
                         onclick=\"window.location.href='listTech'\"
                         style=\"cursor: pointer\"
                         onmouseover=\"this.style.backgroundColor='#e9ecef'\" onmouseout=\"this.style.backgroundColor=''\"
                    >
                        <h2 class=\"card-title display-5 fw-bold text-primary\">{{ NbTech }}</h2>
                        <p class=\"card-text text-muted\"> Techniciens </p>
                    </div>
                </div>
            </div>
            <div class=\"col-12 col-md-4\">
                <div class=\"card shadow-sm h-100\">
                    <div class=\"card-body\"
                         onclick=\"window.location.href='listJob'\"
                         style=\"cursor: pointer\"
                         onmouseover=\"this.style.backgroundColor='#e9ecef'\" onmouseout=\"this.style.backgroundColor=''\"
                    >
                        <h2 class=\"card-title display-5 fw-bold text-primary\">{{ NbJob }}</h2>
                        <p class=\"card-text text-muted\"> Tickets </p>
                    </div>
                </div>
            </div>
            <div class=\"col-12 col-md-4\">
                <div class=\"card shadow-sm h-100\">
                    <div class=\"card-body\"
                         onclick=\"window.location.href='listProjet'\"
                         style=\"cursor: pointer\"
                         onmouseover=\"this.style.backgroundColor='#e9ecef'\" onmouseout=\"this.style.backgroundColor=''\"
                    >
                        <h2 class=\"card-title display-5 fw-bold text-primary\">{{ NbProjet }}</h2>
                        <p class=\"card-text text-muted\"> Projets </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
{% endblock %}", "Home.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Home.twig");
    }
}
