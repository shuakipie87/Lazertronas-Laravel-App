<br/>
<?php $langs = new App\MultiLang(); ?>
@if($langs->isMultiLang())
    <div id="langs" class="form-group">
        <ul class="nav nav-pills col-sm-5">
            <li style="padding:10px 10px 0 0;">{{ trans('admin.langs') }}:</li>
            @foreach($langs->getLangs() as $langId=>$langName)
                <li @if ($langId==1)class="active"@endif><a href="#" data-id="{{ $langName['lang'] }}">{{ $langName['lang'] }}</a></li>
            @endforeach
        </ul>
    </div>
    <div class="clearfix"></div><br/>
    <script type="text/javascript">
        $(document).ready(function () {
            $(".multi").each(function (index, element) {
                var name = $(element).attr('name');
                var type = $(element).get(0).tagName;
                    <?php foreach ($langs->getLangs() as $langId=>$langName): ?>
                    <?php if ($langId>1): ?>
                    <?php if(isset($item)): ?>
                var url = "?lang=<?php echo $langName['lang']; ?>&item_module=<?php echo Request::segment(2) ?>&item_id=<?php echo $item->id; ?>&item_field=";
                <?php endif; ?>
                if (type == "SPAN") {
                    var style = $("[name='" + name + "']").find('textarea').attr("style");
                    $(element).after("<span style='display:none;' class='lang lang_<?php echo $langName['lang']; ?>'><div style='padding-top:5px;font-weight:bold;'><?php echo $langName['lang']; ?></div><textarea name='lang_" + name + "_<?php echo $langName['lang']; ?>'class='form-control redactor'  placeholder='<?php echo $langName['lang']; ?>' style='" + style + "'></textarea></span>");
                        <?php if(isset($item)): ?>
                    var value = $("[name='lang_" + name + "_<?php echo $langName['lang']; ?>']").load("/admin/translate" + url + name, function () {
                            if ($("[name='" + name + "']").find('textarea').hasClass("redactor")) {
                                showEditor();
                            }
                        });
                    <?php else: ?>
                    if ($("[name='" + name + "']").find('textarea').hasClass("redactor")) {
                        showEditor();
                    }
                    <?php endif; ?>
                } else {
                    $(element).after("<input type='text' name='lang_" + name + "_<?php echo $langName['lang']; ?>' value='' class='form-control lang lang_<?php echo $langName['lang']; ?>' style='display:none;' placeholder='<?php echo $langName['lang']; ?>' />");
                    <?php if(isset($item)): ?>
                    $.get('/admin/translate' + url + name, function (result) {
                        $("[name='lang_" + name + "_<?php echo $langName['lang']; ?>']").val(result);
                    });
                    <?php endif; ?>



                }
                <?php else: ?>
                $(element).attr('placeholder', '<?php echo $langName['lang']; ?>');
                <?php endif; ?>
                <?php endforeach ?>



            });
            $("#langs a").click(function () {
                $("#langs li").removeClass('active');
                $(this).parent().addClass('active');
                var lang = $(this).attr('data-id');
                if (lang == $("#langs li").eq(1).find('a').attr('data-id')) {
                    $(".multi").show();
                    $(".lang").hide();
                } else {
                    $(".multi").hide();
                    $(".lang").hide();
                    $(".lang_" + lang).show();
                }
                return false;
            });
        });
    </script>
@endif