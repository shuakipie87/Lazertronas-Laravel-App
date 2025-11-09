//add editor
function showEditor() {
    $('textarea.redactor').froalaEditor({
        // Set the file upload URL.
        fileUploadURL: '/admin/uploader',
        fileUploadParams: {
            id: 'my_editor'
        },
        fileMaxSize: 1024 * 1024 * 30,
        imageUploadURL: '/admin/uploader',
        imageUploadParams: {
            id: 'my_editor'
        },
        imageMaxSize: 1024 * 1024 * 30
    }).on('froalaEditor.contentChanged', function (e, editor) {
        licensed();
    });
    licensed();
}
function licensed() {
    $('.fr-box').each(function() {
        $(this).find('div:last').hide();
    });
}
if( $('.redactor') ) {
    showEditor();
}
//add datepiceker
//      $( ".datepicker" ).datepicker({
//             dateFormat: "yy-mm-dd"
//        });
//     $( ".datepicker-multi" ).multiDatesPicker({
//         dateFormat: "yy-mm-dd"
//     });



      jQuery(function($){
          $( ".timepicker" ).timepicker({
              timeOnlyTitle: 'Pasirinkti laiką',
              timeText: 'Laikas',
              hourText: 'Valanda',
              minuteText: 'Minutė',
              currentText: 'Dabar',
              closeText: 'OK',
              timeFormat: "HH:mm",
              stepMinute: 30
          });

        $.datepicker.regional['lt'] = {
                closeText: 'Uždaryti',
                prevText: '&#x3c;Atgal',
                nextText: 'Pirmyn&#x3e;',
                currentText: 'Šiandien',
                monthNames: ['Sausis','Vasaris','Kovas','Balandis','Gegužė','Birželis',
                'Liepa','Rugpjūtis','Rugsėjis','Spalis','Lapkritis','Gruodis'],
                monthNamesShort: ['Sau','Vas','Kov','Bal','Geg','Bir',
                'Lie','Rugp','Rugs','Spa','Lap','Gru'],
                dayNames: ['sekmadienis','pirmadienis','antradienis','trečiadienis','ketvirtadienis','penktadienis','šeštadienis'],
                dayNamesShort: ['sek','pir','ant','tre','ket','pen','šeš'],
                dayNamesMin: ['Se','Pr','An','Tr','Ke','Pe','Še'],
                weekHeader: 'Wk',
                dateFormat: 'yy-mm-dd',
                firstDay: 1,
                isRTL: false,
                showMonthAfterYear: false,
                yearSuffix: ''};
        $.datepicker.setDefaults($.datepicker.regional['lt']);

    });

var datepicker = $.fn.datepicker.noConflict(); // return $.fn.datepicker to previously assigned value
$.fn.bootstrapDP = datepicker;                 // give $().bootstrapDP the bootstrap-datepicker functionality

$('.datepicker').bootstrapDP({
    multidate: false,
    format: "yyyy-mm-dd"
});
$('.datepicker-multi').bootstrapDP({
    multidate: true,
    format: "yyyy-mm-dd"
});

//label comments 
$('label').each(function() { 
    var com = $(this).attr('data-comment');
    if(com) {
        $(this).append('<small>'+com+'</small>');
    }
    
});    
    //catalog features values
    //types values show/hide
    $('.item_type').change(function() {
        var val = $(this).val();
        if(val>2) {
            $(".feature_values_new").show();
        } else {
            $(".feature_values_new").hide();
        }
    });
    //super select values
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
        $('.js-example-basic-single').select2({tags: true}).on("change", function (e) { 
            var id = $(this).val();
            $.ajax({
                url: "/api/feature/check",
                method: 'post',
                data: {id:id}
            }).done(function(ans) {
                if(ans==0) {
                    if(id>1) { 
                        $('.feat-id-'+id).show();
                    }
                    //$("select option[value="+id+"]").attr('disabled','disabled'); 
                } else {
                    var newf = '<div id='+ans+'><label class="control-label">'+id+'</label><input class="form-control" name="feature_'+ans+'" type="text" value=""></div><br />';
                    $("#features").append(newf);
                }
            });
        }); 
    });
    $('.feature-new').click(function() {
        $('.feature').toggle(); 
        return false;
    });  
    //save new features
    $('.feature .btn').click(function() {
        var name = $("input[name='feature_name_new']").val();
        var type = $("select[name='feature_type_new']").val();
        var body = $("textarea[name='feature_values_new']").val();
        $.ajax({
            url: "/api/feature/add",
            method: 'post',
            data: {name:name, type:type, body:body}
        }).done(function(ans) {
            if(ans==0) {
                $(".feature span").html('Laukas Ypatybės pavadinimas negali būti tuščias ').addClass('alert alert-danger').css('display', 'block');
            } else {
                $(".feature span").hide();
                $('.feature').hide();
                $('.js-example-basic-multiple').select2({
                    ajax: {
                        url: "/api/feature/view",
                        processResults: function (data2) {
                            return {
                                results: data2
                              };  
                        }
                    }                
                });
                /*var vals = $('.js-example-basic-multiple').select2('val');
                vals.push(ans);
                $('.js-example-basic-multiple').delay(1000).select2('val', vals);*/
                
            }
        });
        return false;
    });
    
//product combination price on chnage
$('#combinations').on('change', '.combination-type select', function(){
    var val = $(this).val();
    var el = $(this).parent().parent().find(".combination-price");
    if(val==0) {
        $(el).hide();
    } else {
        $(el).show();
    }
});
//product combination add more 
$('.combination-new').click(function(){
    var comb = $('.combination').last().clone();
    $("#combinations" ).append(comb);
    var comb = $('.combination').last();
    var name = $(comb).find('input:eq(0)');
    var id = $(name).attr('name').split('[');
    var id2 = id[1].split(']');
    if(id2[0]!=undefined) {
        var id = id2[0]*1+1; 
        $(name).attr('name', 'com_name_new['+id+']'); 
        $(comb).find('select:eq(0)').attr('name', 'com_type_new['+id+']'); 
        $(comb).find('input:eq(1)').attr('name', 'com_price_new['+id+']');
        $(comb).find(".combination-price").hide();  
    }
});
//list
$("[data-sortable]").each(function () {
    var el = this;
    var plugin = $(this).attr('data-sortable');
    $(this).sortable({
        items: '[data-sortable-id]',
        update: function () {
            var priority = "";
            $(el).find('[data-sortable-id]').each(function (e) {
                var id = $(this).attr('data-sortable-id');
                if (id != undefined) {
                    priority += ' | ' + id;
                }
            });
            $.post("/admin/priority", {priority: priority, plugin: plugin});
        }
    }).disableSelection();
});