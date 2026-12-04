{**
 * templates/frontend/pages/editorialTeam.tpl
 *
 * Lumen: the free-text editorial team page used by OJS 3.4 (3.5 uses editorialMasthead.tpl).
 * The text from Settings > Journal > Masthead > Editorial Team is printed unchanged, so the
 * lm_team_* markup in the theme's docs/editorial-team-page.html can be pasted into it.
 *}
{include file="frontend/components/header.tpl" pageTitle="about.editorialTeam"}

<div class="page page_editorial_team lm_team">
	{include file="frontend/components/breadcrumbs.tpl" currentTitleKey="about.editorialTeam"}
	{include file="frontend/components/editLink.tpl" page="management" op="settings" path="context" anchor="masthead" sectionTitleKey="about.editorialTeam"}
	<header class="lm_page_head">
		<p class="lm_eyebrow">{translate key="plugins.themes.lumen.team.eyebrow"}</p>
		<h1>{translate key="about.editorialTeam"}</h1>
	</header>
	<div class="lm_team_content">
		{$currentContext->getLocalizedData('editorialTeam')}
	</div>
</div><!-- .page -->

{include file="frontend/components/footer.tpl"}
