{**
 * templates/frontend/pages/editorialMasthead.tpl
 *
 * Lumen: the editorial masthead (OJS 3.5). Each masthead role becomes a section of
 * member cards; roles with one member get a wide card, roles with many members a
 * compact list. Jump links, a principles band and the peer reviewer list are added.
 * The same classes are styled for hand-written pages (see the theme's docs/editorial-team-page.html).
 *}
{include file="frontend/components/header.tpl" pageTitle="common.editorialMasthead"}

<div class="page page_masthead lm_team">
	{include file="frontend/components/breadcrumbs.tpl" currentTitleKey="common.editorialMasthead"}

	<header class="lm_page_head">
		<p class="lm_eyebrow">{translate key="plugins.themes.lumen.team.eyebrow"}</p>
		<h1>{translate key="common.editorialMasthead"}</h1>
		{if $lumen.teamLead}<p class="lm_page_lead">{$lumen.teamLead|escape}</p>{/if}

		<nav class="lm_team_tabs" aria-label="{translate key="plugins.themes.lumen.team.jumpTo"}">
			{foreach from=$mastheadRoles item="mastheadRole"}
				{if array_key_exists($mastheadRole->id, $mastheadUsers)}
					<a href="#lm-role-{$mastheadRole->id|escape}">{$mastheadRole->getLocalizedData('name')|escape}</a>
				{/if}
			{/foreach}
			{if $lumen.principles}<a href="#lm-principles">{translate key="plugins.themes.lumen.team.principles"}</a>{/if}
			{if $reviewers->count()}<a href="#lm-reviewers">{translate key="common.editorialMasthead.peerReviewers"}</a>{/if}
		</nav>
	</header>

	{if empty($mastheadUsers)}
		<p class="lm_empty">{translate key="plugins.themes.lumen.team.empty"}</p>
	{/if}

	{foreach from=$mastheadRoles item="mastheadRole"}
		{if array_key_exists($mastheadRole->id, $mastheadUsers)}
			{assign var="lmMembers" value=$mastheadUsers[$mastheadRole->id]}
			{assign var="lmCount" value=$lmMembers|@count}
			<section class="lm_team_section {if $lmCount == 1}lm_team_section--solo{elseif $lmCount <= 4}lm_team_section--cards{else}lm_team_section--list{/if}" id="lm-role-{$mastheadRole->id|escape}">
				<div class="lm_team_head">
					<h2>{$mastheadRole->getLocalizedData('name')|escape}</h2>
					<span class="lm_team_count">{if $lmCount == 1}{translate key="plugins.themes.lumen.team.member"}{else}{translate key="plugins.themes.lumen.team.members" count=$lmCount}{/if}</span>
				</div>
				<ul class="lm_team_grid" role="list">
				{foreach from=$lmMembers item="mastheadUser"}
					{assign var="lmName" value=$mastheadUser['user']->getFullName()}
					<li class="lm_member">
						<span class="lm_member_avatar" aria-hidden="true">{$lmName|lumen_initials|escape}</span>
						<div class="lm_member_body">
							<h3 class="lm_member_name">
								{$lmName|escape}
								{if $mastheadUser['user']->getData('orcid') && $mastheadUser['user']->hasVerifiedOrcid()}
									<a class="lm_member_orcid" href="{$mastheadUser['user']->getData('orcid')|escape}" target="_blank" rel="noopener" aria-label="{translate key="common.editorialHistory.page.orcidLink" name=$lmName|escape}">{$orcidIcon}</a>
								{/if}
							</h3>
							{if !empty($mastheadUser['user']->getLocalizedData('affiliation'))}
								<p class="lm_member_aff">{$mastheadUser['user']->getLocalizedData('affiliation')|escape}</p>
							{/if}
							{if !empty($mastheadUser['dateStart'])}
								<p class="lm_member_meta">{translate key="plugins.themes.lumen.team.since" date=$mastheadUser['dateStart']|escape}</p>
							{/if}
						</div>
					</li>
				{/foreach}
				</ul>
			</section>
		{/if}
	{/foreach}

	{if $lumen.principles}
		<section class="lm_team_section lm_team_section--principles" id="lm-principles">
			<div class="lm_team_head"><h2>{translate key="plugins.themes.lumen.team.principles"}</h2></div>
			<div class="lm_principles">
				{foreach from=$lumen.principles item="lmPrinciple"}
					<div class="lm_principle">
						<h3>{$lmPrinciple.title|escape}</h3>
						{if $lmPrinciple.text}<p>{$lmPrinciple.text|escape}</p>{/if}
					</div>
				{/foreach}
			</div>
		</section>
	{/if}

	{if $reviewers->count()}
		<section class="lm_team_section lm_team_section--list lm_team_section--reviewers" id="lm-reviewers">
			<div class="lm_team_head"><h2>{translate key="common.editorialMasthead.peerReviewers"}</h2></div>
			<p class="lm_team_note">{translate key="common.editorialMasthead.peerReviewers.description" year=$previousYear}</p>
			<ul class="lm_team_grid" role="list">
			{foreach from=$reviewers item="reviewer"}
				{assign var="lmName" value=$reviewer->getFullName()}
				<li class="lm_member">
					<span class="lm_member_avatar" aria-hidden="true">{$lmName|lumen_initials|escape}</span>
					<div class="lm_member_body">
						<h3 class="lm_member_name">
							{$lmName|escape}
							{if $reviewer->getData('orcid') && $reviewer->getData('orcidAccessToken')}
								<a class="lm_member_orcid" href="{$reviewer->getData('orcid')|escape}" target="_blank" rel="noopener" aria-label="{translate key="common.editorialHistory.page.orcidLink" name=$lmName|escape}">{$orcidIcon}</a>
							{/if}
						</h3>
						{if !empty($reviewer->getLocalizedData('affiliation'))}
							<p class="lm_member_aff">{$reviewer->getLocalizedData('affiliation')|escape}</p>
						{/if}
					</div>
				</li>
			{/foreach}
			</ul>
		</section>
	{/if}

	<p class="lm_team_history">
		{capture assign=editorialHistoryUrl}{url page="about" op="editorialHistory" router=\PKP\core\PKPApplication::ROUTE_PAGE}{/capture}
		{translate key="about.editorialMasthead.linkToEditorialHistory" url=$editorialHistoryUrl}
	</p>
</div><!-- .page -->

{include file="frontend/components/footer.tpl"}
