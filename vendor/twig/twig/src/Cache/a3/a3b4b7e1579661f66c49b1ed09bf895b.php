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

/* Job/Create.twig */
class __TwigTemplate_23eb9cd69508f47936e3a302f0247a6f extends Template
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
        if ((($tmp = ($context["FokCreate"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 11
            yield "            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                Ticket créé
            </div>
        ";
        }
        // line 15
        yield "    </div>
    <br>
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Nouveau Ticket </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Titre\" class=\"form-label\"> Titre *</label>
                <input type=\"text\" name=\"Titre\" id=\"Titre\" maxlength=\"20\" class=\"form-control\" required>
            </div>
            <div class=\"mb-3\">
                <label for=\"Fk_Projet\" class=\"form-label\"> Projet *</label>
                <select name=\"Fk_Projet\" id=\"Fk_Projet\" class=\"form-select\" required>
                    <option value=\"\" disabled selected>-- Choisir un projet --</option>
                    ";
        // line 29
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TProjetTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentProjet"]) {
            // line 30
            yield "                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_DClotEst", [], "method", false, false, false, 30) > $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y-m-d"))) {
                // line 31
                yield "                            <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 31), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Ident", [], "method", false, false, false, 31), "html", null, true);
                yield "</option>
                        ";
            }
            // line 33
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentProjet'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 34
        yield "                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Parent\" class=\"form-label\"> Job parent </label>
                <select name=\"Parent\" id=\"Parent\" class=\"form-select\">
                    <option value=\"\"> -- Aucun (job racine) -- </option>
                    ";
        // line 40
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TJobTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentJob"]) {
            // line 41
            yield "                        <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 41), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Titre", [], "method", false, false, false, 41), "html", null, true);
            yield "</option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentJob'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 43
        yield "                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description  </label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\">
            </div>
            <div class=\"mb-3\">
                <label for=\"Statut\" class=\"form-label\"> Statut *</label>
                <select name=\"Statut\" id=\"Statut\" class=\"form-select\" required
                        onchange=\"F_OnStatutChange(this.value)\"
                >
                    <option value=\"ouvert\" selected>Ouvert</option>
                    <option value=\"en_attente\">En attente</option>
                    <option value=\"resolu\">Résolu</option>
                    <option value=\"annule\">Annulé</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Prior\" class=\"form-label\"> Priorité * </label>
                <select name=\"Prior\" id=\"Prior\" class=\"form-select\" required>
                    <option value=\"1\" selected>1 - Urgente</option>
                    <option value=\"2\">2 - Haute</option>
                    <option value=\"3\">3 - Normale</option>
                    <option value=\"4\">4 - Basse</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Dstart\" class=\"form-label\"> Date Début *</label>
                <input type=\"date\" name=\"Dstart\" id=\"Dstart\" class=\"form-control\" required
                       onchange=\"F_OnDstartChange(this.value)\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Dech\" class=\"form-label\"> Date d'échéance * </label>
                <input type=\"date\" name=\"Dech\" id=\"Dech\" class=\"form-control\" required
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"DClot\" class=\"form-label\"> Date Clôture </label>
                <input type=\"date\" name=\"DClot\" id=\"DClot\" class=\"form-control\"
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
        </fieldset>
        <br>
        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
    </form>

    <script>
        // check et limite dates dans inputs au changement d'un input
        function F_OnDstartChange(Dstart) {
            document.getElementById('Dech').min  = Dstart;
            document.getElementById('DClot').min = Dstart;
        }

        // check et limite dates dans inputs au changement d'un input
        function F_UpdateDstartMax() {
            const Dech  = document.getElementById('Dech').value;
            const DClot = document.getElementById('DClot').value;
            const TDates = [Dech, DClot].filter(d => d !== '');

            if (TDates.length > 0)
                document.getElementById('Dstart').max = TDates.reduce((a, b) => a < b ? a : b);
            else
                document.getElementById('Dstart').removeAttribute('max');
        }

        // au changement du statut en resolu/annule, date de cloture deviens exigee
        function F_OnStatutChange(Statut) {
            const DClot = document.getElementById('DClot');
            const DClotLabel = document.querySelector('label[for=\"DClot\"]');
            if (Statut === 'resolu' || Statut === 'annule') {
                DClot.required = true;
                DClotLabel.textContent = ' Date Clôture *';
            } else {
                DClot.required = false;
                DClot.removeAttribute('required');
                DClotLabel.textContent = ' Date Clôture';
            }
        }
    </script>

";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Job/Create.twig";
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
        return array (  142 => 43,  131 => 41,  127 => 40,  119 => 34,  113 => 33,  105 => 31,  102 => 30,  98 => 29,  82 => 15,  76 => 11,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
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
        {% if FokCreate %}
            <div class=\"alert alert-success py-1 px-2 small\" role=\"alert\">
                Ticket créé
            </div>
        {% endif %}
    </div>
    <br>
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Nouveau Ticket </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Titre\" class=\"form-label\"> Titre *</label>
                <input type=\"text\" name=\"Titre\" id=\"Titre\" maxlength=\"20\" class=\"form-control\" required>
            </div>
            <div class=\"mb-3\">
                <label for=\"Fk_Projet\" class=\"form-label\"> Projet *</label>
                <select name=\"Fk_Projet\" id=\"Fk_Projet\" class=\"form-select\" required>
                    <option value=\"\" disabled selected>-- Choisir un projet --</option>
                    {% for CurrentProjet in TProjetTwig %}
                        {% if CurrentProjet.get_DClotEst() > \"now\"|date(\"Y-m-d\") %}
                            <option value=\"{{ CurrentProjet.get_Pk() }}\">{{ CurrentProjet.get_Ident() }}</option>
                        {% endif %}
                    {% endfor %}
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Parent\" class=\"form-label\"> Job parent </label>
                <select name=\"Parent\" id=\"Parent\" class=\"form-select\">
                    <option value=\"\"> -- Aucun (job racine) -- </option>
                    {% for CurrentJob in TJobTwig %}
                        <option value=\"{{ CurrentJob.get_Pk() }}\">{{ CurrentJob.get_Titre() }}</option>
                    {% endfor %}
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description  </label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\">
            </div>
            <div class=\"mb-3\">
                <label for=\"Statut\" class=\"form-label\"> Statut *</label>
                <select name=\"Statut\" id=\"Statut\" class=\"form-select\" required
                        onchange=\"F_OnStatutChange(this.value)\"
                >
                    <option value=\"ouvert\" selected>Ouvert</option>
                    <option value=\"en_attente\">En attente</option>
                    <option value=\"resolu\">Résolu</option>
                    <option value=\"annule\">Annulé</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Prior\" class=\"form-label\"> Priorité * </label>
                <select name=\"Prior\" id=\"Prior\" class=\"form-select\" required>
                    <option value=\"1\" selected>1 - Urgente</option>
                    <option value=\"2\">2 - Haute</option>
                    <option value=\"3\">3 - Normale</option>
                    <option value=\"4\">4 - Basse</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Dstart\" class=\"form-label\"> Date Début *</label>
                <input type=\"date\" name=\"Dstart\" id=\"Dstart\" class=\"form-control\" required
                       onchange=\"F_OnDstartChange(this.value)\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Dech\" class=\"form-label\"> Date d'échéance * </label>
                <input type=\"date\" name=\"Dech\" id=\"Dech\" class=\"form-control\" required
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"DClot\" class=\"form-label\"> Date Clôture </label>
                <input type=\"date\" name=\"DClot\" id=\"DClot\" class=\"form-control\"
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
        </fieldset>
        <br>
        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Retour\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
    </form>

    <script>
        // check et limite dates dans inputs au changement d'un input
        function F_OnDstartChange(Dstart) {
            document.getElementById('Dech').min  = Dstart;
            document.getElementById('DClot').min = Dstart;
        }

        // check et limite dates dans inputs au changement d'un input
        function F_UpdateDstartMax() {
            const Dech  = document.getElementById('Dech').value;
            const DClot = document.getElementById('DClot').value;
            const TDates = [Dech, DClot].filter(d => d !== '');

            if (TDates.length > 0)
                document.getElementById('Dstart').max = TDates.reduce((a, b) => a < b ? a : b);
            else
                document.getElementById('Dstart').removeAttribute('max');
        }

        // au changement du statut en resolu/annule, date de cloture deviens exigee
        function F_OnStatutChange(Statut) {
            const DClot = document.getElementById('DClot');
            const DClotLabel = document.querySelector('label[for=\"DClot\"]');
            if (Statut === 'resolu' || Statut === 'annule') {
                DClot.required = true;
                DClotLabel.textContent = ' Date Clôture *';
            } else {
                DClot.required = false;
                DClot.removeAttribute('required');
                DClotLabel.textContent = ' Date Clôture';
            }
        }
    </script>

{% endblock %}", "Job/Create.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Job\\Create.twig");
    }
}
