<form id="partial_add_form" name="partial_add_form" method="post" action="{$backend_base_url}">
    <input type="hidden" name="action" id="action" value="add_partial" />
</form>
<form id="partial_form" name="partial_form" method="post"
      action="{$backend_base_url}&partial={$current_partial_id}" enctype="multipart/form-data">
    <input type="hidden" name="action" id="action" value="update_partial" />
    <div class="content_left_column">
        {$partials_list}
    </div>
    <div class="content_right_column">
        {$partial_editor}
        {$partial_code_editor}
    </div>
</form>
