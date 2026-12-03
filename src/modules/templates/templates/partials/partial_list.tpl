<ul>
    {foreach from=$partials item=partial}
        {assign var=li_class value=""}
        {if $partial.is_active}
            {assign var=li_class value="active"}
        {/if}
        <li class="{$li_class}">
            <a href="{$backend_base_url}&partial={$partial.id}">{$partial.name}</a>
        </li>
    {/foreach}
</ul>
