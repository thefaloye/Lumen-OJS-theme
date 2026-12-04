{**
 * templates/frontend/pages/editorialMastheadDisabled.tpl
 *
 * Lumen: OJS 3.5 shows this page when "Present a masthead based on user enrollments" is off.
 * It prints the free text saved in the journal's editorial history field, so the lm_team_*
 * markup from the theme's docs/editorial-team-page.html can be pasted there.
 *}
{include file="frontend/components/header.tpl" pageTitle="common.editorialMasthead"}

<div class="page page_masthead lm_team">
	{include file="frontend/components/breadcrumbs.tpl" currentTitleKey="common.editorialMasthead"}
	{include file="frontend/components/editLink.tpl" page="management" op="settings" path="context" anchor="masthead" sectionTitleKey="common.editorialMasthead"}
	<header class="lm_page_head">
		<p class="lm_eyebrow">{translate key="plugins.themes.lumen.team.eyebrow"}</p>
		<h1>{translate key="common.editorialMasthead"}</h1>
	</header>
	<div class="lm_team_content">
		{$currentContext->getLocalizedData('editorialHistory')}
	</div>
</div><!-- .page -->

{include file="frontend/components/footer.tpl"}
