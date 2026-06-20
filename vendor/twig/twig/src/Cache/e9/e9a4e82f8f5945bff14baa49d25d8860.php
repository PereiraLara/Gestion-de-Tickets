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

/* User/Create.twig */
class __TwigTemplate_e56c19b1990e54aee34b03fb2057f5c1 extends Template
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
            'title' => [$this, 'block_title'],
            'th1' => [$this, 'block_th1'],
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
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " Création Utilisateur ";
        yield from [];
    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_th1(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        yield " FORMULAIRE DE CREATION D'UN UTILISATEUR ";
        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 5
        yield "    <br><br>
    <form method=\"post\" onsubmit=\"return F_CheckPswdC(this)\">
        <fieldset>
            <legend> Nouvel Utilisateur </legend>
            <br>
            <div class=\"row g-3 align-items-center\">
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <select class=\"form-select\" name=\"Profil\" id=\"Profil\" onchange=\"F_Visible(this)\">
                        <option value = \"0\" selected>Profil Simplifié</option>
                        <option value =\"1\">Profil Complet</option>
                    </select>
                </div>
            </div>
            <br>
            <div class=\"row g-3 align-items-center\">
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <label for=\"Login\" class=\"col-form-label\"> Login </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Login\" id=\"Login\" size=\"25\" maxlength=\"20\"  class=\"form-control\" required autofocus onmouseover=\"F_Bcol(this, '#ffda6a')\" onmouseleave=\"F_Bcol(this, '')\">
                </div>
                <div class=\"col-auto\">
                    <label for=\"Pswd\" class=\"col-form-label\"> Password </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"password\" name=\"Pswd\" id=\"Pswd\" size=\"25\" maxlength=\"20\" class=\"form-control\" required onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">
                </div>
                <div class=\"col-auto\">
                    <label for=\"PswdC\" class=\"col-form-label\"> Password Confirmation </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"password\" name=\"PswdC\" id=\"PswdC\" size=\"25\" maxlength=\"20\" class=\"form-control\" required onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">
                </div>
            </div>
            <br>
            <div class=\"row g-3 align-items-center\" id=\"optionnel\" hidden=\"true\">
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <label for=\"Nom\"> Nom </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Nom\" id=\"Nom\" size=\"27\" maxlength=\"25\" class=\"form-control\">
                </div>
                <div class=\"col-auto\">
                    <label for=\"Pren\"> Prénom </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Pren\" id=\"Pren\" size=\"27\" maxlength=\"55\"  class=\"form-control\">
                </div>
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <label for=\"Email\"> Email </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Email\" id=\"Email\" size=\"27\" maxlength=\"25\"  class=\"form-control\">
                </div>
            </div>
            <div class=\"row g-3 align-items-center\" >
                <div class=\"col-auto\"> <p>   </p> </div>
            </div>
        </fieldset>
        <br>
        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"reset\" value=\"Annuler\" class=\"btn btn-secondary mb-3\">
    </form>




<!--
    <form method=\"post\">
        <fieldset>
            <legend> Nouvel utilisateur </legend>
            <br>
            <label for=\"Login\"> Login </label>
            <input type=\"text\" name=\"Login\" id=\"Login\" required>
            <br><br>
            <label for=\"Pswd\"> Mot de passe </label>
            <input type=\"password\" name=\"Pswd\" id=\"Pswd\" required>
            <br><br>
            <label for=\"PswdC\"> Mot de passe - Confirmation </label>
            <input type=\"password\" name=\"PswdC\" id=\"PswdC\" required>
            <br><br>
            <label for=\"Email\"> Email </label>
            <input type=\"Email\" name=\"Email\" id=\"Email\">
            <br><br>
            <label for=\"Nom\"> NOM </label>
            <input type=\"text\" name=\"Nom\" id=\"Nom\">
            <br><br>
            <label for=\"Pren\"> Prénom </label>
            <input type=\"text\" name=\"Pren\" id=\"Pren\">
            <br><br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Valider\">
        <input type=\"reset\" value=\"Annuler\">
    </form>

 -->
    <br>
    ";
        // line 107
        if ((($tmp = ($context["FokCreate"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " <p> Utilisateur créé </p> ";
        }
        // line 108
        yield "    ";
        if ((($tmp = ($context["ErrorMess"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            yield " <p> ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["ErrorMess"] ?? null), "html", null, true);
            yield " </p> ";
        }
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "User/Create.twig";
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
        return array (  190 => 108,  186 => 107,  82 => 5,  75 => 4,  64 => 3,  53 => 2,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \"Base.twig\" %}
{% block title %} Création Utilisateur {% endblock %}
{% block th1 %} FORMULAIRE DE CREATION D'UN UTILISATEUR {% endblock %}
{% block content %}
    <br><br>
    <form method=\"post\" onsubmit=\"return F_CheckPswdC(this)\">
        <fieldset>
            <legend> Nouvel Utilisateur </legend>
            <br>
            <div class=\"row g-3 align-items-center\">
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <select class=\"form-select\" name=\"Profil\" id=\"Profil\" onchange=\"F_Visible(this)\">
                        <option value = \"0\" selected>Profil Simplifié</option>
                        <option value =\"1\">Profil Complet</option>
                    </select>
                </div>
            </div>
            <br>
            <div class=\"row g-3 align-items-center\">
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <label for=\"Login\" class=\"col-form-label\"> Login </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Login\" id=\"Login\" size=\"25\" maxlength=\"20\"  class=\"form-control\" required autofocus onmouseover=\"F_Bcol(this, '#ffda6a')\" onmouseleave=\"F_Bcol(this, '')\">
                </div>
                <div class=\"col-auto\">
                    <label for=\"Pswd\" class=\"col-form-label\"> Password </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"password\" name=\"Pswd\" id=\"Pswd\" size=\"25\" maxlength=\"20\" class=\"form-control\" required onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">
                </div>
                <div class=\"col-auto\">
                    <label for=\"PswdC\" class=\"col-form-label\"> Password Confirmation </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"password\" name=\"PswdC\" id=\"PswdC\" size=\"25\" maxlength=\"20\" class=\"form-control\" required onfocus=\"F_Bcol(this, '#ffda6a')\" onfocusout=\"F_Bcol(this, '')\">
                </div>
            </div>
            <br>
            <div class=\"row g-3 align-items-center\" id=\"optionnel\" hidden=\"true\">
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <label for=\"Nom\"> Nom </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Nom\" id=\"Nom\" size=\"27\" maxlength=\"25\" class=\"form-control\">
                </div>
                <div class=\"col-auto\">
                    <label for=\"Pren\"> Prénom </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Pren\" id=\"Pren\" size=\"27\" maxlength=\"55\"  class=\"form-control\">
                </div>
                <div class=\"col-auto\"> <p>   </p> </div>
                <div class=\"col-auto\">
                    <label for=\"Email\"> Email </label>
                </div>
                <div class=\"col-auto\">
                    <input type=\"text\" name=\"Email\" id=\"Email\" size=\"27\" maxlength=\"25\"  class=\"form-control\">
                </div>
            </div>
            <div class=\"row g-3 align-items-center\" >
                <div class=\"col-auto\"> <p>   </p> </div>
            </div>
        </fieldset>
        <br>
        <input type=\"submit\" value=\"Valider\" class=\"btn btn-primary mb-3\">
        <input type=\"reset\" value=\"Annuler\" class=\"btn btn-secondary mb-3\">
    </form>




<!--
    <form method=\"post\">
        <fieldset>
            <legend> Nouvel utilisateur </legend>
            <br>
            <label for=\"Login\"> Login </label>
            <input type=\"text\" name=\"Login\" id=\"Login\" required>
            <br><br>
            <label for=\"Pswd\"> Mot de passe </label>
            <input type=\"password\" name=\"Pswd\" id=\"Pswd\" required>
            <br><br>
            <label for=\"PswdC\"> Mot de passe - Confirmation </label>
            <input type=\"password\" name=\"PswdC\" id=\"PswdC\" required>
            <br><br>
            <label for=\"Email\"> Email </label>
            <input type=\"Email\" name=\"Email\" id=\"Email\">
            <br><br>
            <label for=\"Nom\"> NOM </label>
            <input type=\"text\" name=\"Nom\" id=\"Nom\">
            <br><br>
            <label for=\"Pren\"> Prénom </label>
            <input type=\"text\" name=\"Pren\" id=\"Pren\">
            <br><br>
        </fieldset>
        <br><br>
        <input type=\"submit\" value=\"Valider\">
        <input type=\"reset\" value=\"Annuler\">
    </form>

 -->
    <br>
    {% if FokCreate %} <p> Utilisateur créé </p> {% endif %}
    {% if ErrorMess %} <p> {{ErrorMess}} </p> {% endif %}
{% endblock %}", "User/Create.twig", "C:\\wamp64\\www\\MVC2526B\\Src\\View\\User\\Create.twig");
    }
}
