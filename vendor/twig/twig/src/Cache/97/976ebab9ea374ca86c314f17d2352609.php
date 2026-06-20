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

/* Job/Update.twig */
class __TwigTemplate_da8609a88c4cf106dfa3630fa013e439 extends Template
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
        yield "    </div>
    <br>
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Modification Ticket : ";
        // line 14
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Titre", [], "method", false, false, false, 14), "html", null, true);
        yield " </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Titre\" class=\"form-label\"> Titre </label>
                <input type=\"text\" name=\"Titre\" id=\"Titre\" maxlength=\"20\" class=\"form-control\" required
                       value=\"";
        // line 19
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Titre", [], "method", false, false, false, 19), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Fk_Projet\" class=\"form-label\"> Projet * </label>
                <select name=\"Fk_Projet\" id=\"Fk_Projet\" class=\"form-select\" required>
                    ";
        // line 25
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TProjetTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentProjet"]) {
            // line 26
            yield "                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_DClotEst", [], "method", false, false, false, 26) > $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y-m-d"))) {
                // line 27
                yield "                            <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 27), "html", null, true);
                yield "\" ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Pk", [], "method", false, false, false, 27) == CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Fk_Projet", [], "method", false, false, false, 27))) {
                    yield "selected";
                }
                yield ">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentProjet"], "get_Ident", [], "method", false, false, false, 27), "html", null, true);
                yield "</option>
                        ";
            }
            // line 29
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentProjet'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 30
        yield "                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Parent\" class=\"form-label\"> Job parent </label>
                <select name=\"Parent\" id=\"Parent\" class=\"form-select\">
                    <option value=\"\" ";
        // line 35
        if ((null === CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Parent", [], "method", false, false, false, 35))) {
            yield "selected";
        }
        yield "> -- Aucun (job racine) -- </option>
                    ";
        // line 36
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["TJobTwig"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["CurrentJob"]) {
            // line 37
            yield "                        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 37) != CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Pk", [], "method", false, false, false, 37))) {
                // line 38
                yield "                            <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 38), "html", null, true);
                yield "\" ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Pk", [], "method", false, false, false, 38) == CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Parent", [], "method", false, false, false, 38))) {
                    yield "selected";
                }
                yield ">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["CurrentJob"], "get_Titre", [], "method", false, false, false, 38), "html", null, true);
                yield "</option>
                        ";
            }
            // line 40
            yield "                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['CurrentJob'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 41
        yield "                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description </label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\"
                       value=\"";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Descr", [], "method", false, false, false, 46), "html", null, true);
        yield "\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Statut\" class=\"form-label\"> Statut *</label>
                <select name=\"Statut\" id=\"Statut\" class=\"form-select\" required
                        onchange=\"F_OnStatutChange(this.value)\"
                >
                    <option value=\"ouvert\" ";
        // line 54
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Statut", [], "method", false, false, false, 54) == "ouvert")) {
            yield "selected";
        }
        yield ">Ouvert</option>
                    <option value=\"en_attente\" ";
        // line 55
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Statut", [], "method", false, false, false, 55) == "en_attente")) {
            yield "selected";
        }
        yield ">En attente</option>
                    <option value=\"resolu\" ";
        // line 56
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Statut", [], "method", false, false, false, 56) == "resolu")) {
            yield "selected";
        }
        yield ">Résolu</option>
                    <option value=\"annule\" ";
        // line 57
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Statut", [], "method", false, false, false, 57) == "annule")) {
            yield "selected";
        }
        yield ">Annulé</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Prior\" class=\"form-label\"> Priorité *</label>
                <select name=\"Prior\" id=\"Prior\" class=\"form-select\" required>
                    <option value=\"1\" ";
        // line 63
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Prior", [], "method", false, false, false, 63) == 1)) {
            yield "selected";
        }
        yield ">1 - Urgente</option>
                    <option value=\"2\" ";
        // line 64
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Prior", [], "method", false, false, false, 64) == 2)) {
            yield "selected";
        }
        yield ">2 - Haute</option>
                    <option value=\"3\" ";
        // line 65
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Prior", [], "method", false, false, false, 65) == 3)) {
            yield "selected";
        }
        yield ">3 - Normale</option>
                    <option value=\"4\" ";
        // line 66
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Prior", [], "method", false, false, false, 66) == 4)) {
            yield "selected";
        }
        yield ">4 - Basse</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Dstart\" class=\"form-label\"> Date Début * </label>
                <input type=\"date\" name=\"Dstart\" id=\"Dstart\" class=\"form-control\" required
                       value=\"";
        // line 72
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Dstart", [], "method", false, false, false, 72), "html", null, true);
        yield "\"
                       onchange=\"F_OnDstartChange(this.value)\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Dech\" class=\"form-label\"> Date d'échéance * </label>
                <input type=\"date\" name=\"Dech\" id=\"Dech\" class=\"form-control\" required
                       value=\"";
        // line 79
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_Dech", [], "method", false, false, false, 79), "html", null, true);
        yield "\"
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"DClot\" class=\"form-label\"> Date Clôture </label>
                <input type=\"date\" name=\"DClot\" id=\"DClot\" class=\"form-control\"
                       value=\"";
        // line 86
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, ($context["pJobTwig"] ?? null), "get_DClot", [], "method", false, false, false, 86), "html", null, true);
        yield "\"
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
    </form>

    <script>
        function F_OnDstartChange(Dstart) {
            document.getElementById('Dech').min  = Dstart;
            document.getElementById('DClot').min = Dstart;
        }

        function F_UpdateDstartMax() {
            const Dech  = document.getElementById('Dech').value;
            const DClot = document.getElementById('DClot').value;
            const TDates = [Dech, DClot].filter(d => d !== '');

            if (TDates.length > 0)
                document.getElementById('Dstart').max = TDates.reduce((a, b) => a < b ? a : b);
            else
                document.getElementById('Dstart').removeAttribute('max');
        }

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

        document.addEventListener('DOMContentLoaded', function() {
            F_UpdateDstartMax();
            F_OnDstartChange(document.getElementById('Dstart').value);
            F_OnStatutChange(document.getElementById('Statut').value);
        });
    </script>
";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "Job/Update.twig";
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
        return array (  255 => 86,  245 => 79,  235 => 72,  224 => 66,  218 => 65,  212 => 64,  206 => 63,  195 => 57,  189 => 56,  183 => 55,  177 => 54,  166 => 46,  159 => 41,  153 => 40,  141 => 38,  138 => 37,  134 => 36,  128 => 35,  121 => 30,  115 => 29,  103 => 27,  100 => 26,  96 => 25,  87 => 19,  79 => 14,  73 => 10,  67 => 7,  64 => 6,  62 => 5,  58 => 3,  51 => 2,  40 => 1,);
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
    </div>
    <br>
    <form method=\"post\" class=\"container\" style=\"max-width: 500px;\">
        <fieldset>
            <legend> Modification Ticket : {{ pJobTwig.get_Titre() }} </legend>
            <br>
            <div class=\"mb-3\">
                <label for=\"Titre\" class=\"form-label\"> Titre </label>
                <input type=\"text\" name=\"Titre\" id=\"Titre\" maxlength=\"20\" class=\"form-control\" required
                       value=\"{{ pJobTwig.get_Titre() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Fk_Projet\" class=\"form-label\"> Projet * </label>
                <select name=\"Fk_Projet\" id=\"Fk_Projet\" class=\"form-select\" required>
                    {% for CurrentProjet in TProjetTwig %}
                        {% if CurrentProjet.get_DClotEst() > \"now\"|date(\"Y-m-d\") %}
                            <option value=\"{{ CurrentProjet.get_Pk() }}\" {% if CurrentProjet.get_Pk() == pJobTwig.get_Fk_Projet() %}selected{% endif %}>{{ CurrentProjet.get_Ident() }}</option>
                        {% endif %}
                    {% endfor %}
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Parent\" class=\"form-label\"> Job parent </label>
                <select name=\"Parent\" id=\"Parent\" class=\"form-select\">
                    <option value=\"\" {% if pJobTwig.get_Parent() is null %}selected{% endif %}> -- Aucun (job racine) -- </option>
                    {% for CurrentJob in TJobTwig %}
                        {% if CurrentJob.get_Pk() != pJobTwig.get_Pk() %}
                            <option value=\"{{ CurrentJob.get_Pk() }}\" {% if CurrentJob.get_Pk() == pJobTwig.get_Parent() %}selected{% endif %}>{{ CurrentJob.get_Titre() }}</option>
                        {% endif %}
                    {% endfor %}
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Descr\" class=\"form-label\"> Description </label>
                <input type=\"text\" name=\"Descr\" id=\"Descr\" maxlength=\"20\" class=\"form-control\"
                       value=\"{{ pJobTwig.get_Descr() }}\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Statut\" class=\"form-label\"> Statut *</label>
                <select name=\"Statut\" id=\"Statut\" class=\"form-select\" required
                        onchange=\"F_OnStatutChange(this.value)\"
                >
                    <option value=\"ouvert\" {% if pJobTwig.get_Statut() == 'ouvert' %}selected{% endif %}>Ouvert</option>
                    <option value=\"en_attente\" {% if pJobTwig.get_Statut() == 'en_attente' %}selected{% endif %}>En attente</option>
                    <option value=\"resolu\" {% if pJobTwig.get_Statut() == 'resolu' %}selected{% endif %}>Résolu</option>
                    <option value=\"annule\" {% if pJobTwig.get_Statut() == 'annule' %}selected{% endif %}>Annulé</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Prior\" class=\"form-label\"> Priorité *</label>
                <select name=\"Prior\" id=\"Prior\" class=\"form-select\" required>
                    <option value=\"1\" {% if pJobTwig.get_Prior() == 1 %}selected{% endif %}>1 - Urgente</option>
                    <option value=\"2\" {% if pJobTwig.get_Prior() == 2 %}selected{% endif %}>2 - Haute</option>
                    <option value=\"3\" {% if pJobTwig.get_Prior() == 3 %}selected{% endif %}>3 - Normale</option>
                    <option value=\"4\" {% if pJobTwig.get_Prior() == 4 %}selected{% endif %}>4 - Basse</option>
                </select>
            </div>
            <div class=\"mb-3\">
                <label for=\"Dstart\" class=\"form-label\"> Date Début * </label>
                <input type=\"date\" name=\"Dstart\" id=\"Dstart\" class=\"form-control\" required
                       value=\"{{ pJobTwig.get_Dstart() }}\"
                       onchange=\"F_OnDstartChange(this.value)\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"Dech\" class=\"form-label\"> Date d'échéance * </label>
                <input type=\"date\" name=\"Dech\" id=\"Dech\" class=\"form-control\" required
                       value=\"{{ pJobTwig.get_Dech() }}\"
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
            <div class=\"mb-3\">
                <label for=\"DClot\" class=\"form-label\"> Date Clôture </label>
                <input type=\"date\" name=\"DClot\" id=\"DClot\" class=\"form-control\"
                       value=\"{{ pJobTwig.get_DClot() }}\"
                       onchange=\"F_UpdateDstartMax()\"
                >
            </div>
        </fieldset>

        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"button\" value=\"Annuler\" class=\"btn btn-secondary mb-3\" onclick=\"window.location.href='listJob'\">
    </form>

    <script>
        function F_OnDstartChange(Dstart) {
            document.getElementById('Dech').min  = Dstart;
            document.getElementById('DClot').min = Dstart;
        }

        function F_UpdateDstartMax() {
            const Dech  = document.getElementById('Dech').value;
            const DClot = document.getElementById('DClot').value;
            const TDates = [Dech, DClot].filter(d => d !== '');

            if (TDates.length > 0)
                document.getElementById('Dstart').max = TDates.reduce((a, b) => a < b ? a : b);
            else
                document.getElementById('Dstart').removeAttribute('max');
        }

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

        document.addEventListener('DOMContentLoaded', function() {
            F_UpdateDstartMax();
            F_OnDstartChange(document.getElementById('Dstart').value);
            F_OnStatutChange(document.getElementById('Statut').value);
        });
    </script>
{% endblock %}", "Job/Update.twig", "C:\\wamp64\\www\\PEREILAR\\Src\\View\\Job\\Update.twig");
    }
}
