Dropzone.autoDiscover = false;
$(document).ready(function() {
  $("img").tooltip();

  $('body').tooltip({
      selector: '[data-toggle="tooltip"]'
  });



  if($("form#docsup").length > 0) {
    
    var myDropzone = new Dropzone("form#docsup", {
      url: $("form#docsup").attr("action"),
      addRemoveLinks: false,
      clickable: true,
      drop: function(event) {
        $(".dzmssg").fadeOut(50);
      },
      dragenter: function(event) {
        $(".dzmssg").fadeTo(50,.3);
      },
      dragleave: function() {
        $(".dzmssg").fadeTo(50,1);
      },
      accept: function(file, done) {
        done(); 
      },
      success: function(file,data) {
        var d = $.parseJSON(data);
        if(d.user==null) {
          d.user='';
        }
        var $add = $(".add-row:last");
        var $new = $add.clone();
        $new.find(".file-name").html("<a href='"+base_url+"docs/"+d.filename+"' target='_blank'>"+d.filename+"</a>");
        $new.find("select[name=doc_type]").attr("data-id",d.id);
        $new.find("select[name=doc_cat]").attr("data-id",d.id);
        $new.find(".date").html(d.date);
        $new.find(".user").html(d.user);
        $new.find(".save-doc").attr("data-doc-id",d.id);
        
        //$("<tr><td><a href='"+base_url+"docs/"+d.filename+"' target='_blank'>"+d.filename+"</a></td><td></td><td></td><td>"+d.date+"</td><td>"+d.user+"</td><td></td></tr>").appendTo($("form#docsup").find("tbody"));
        $(".dz-preview").remove();
        $new.insertBefore($add).show();
      }
    });
  }


  if(window.location.hash!='') {
    var it = window.location.hash.replace("#page","");
    $(".quote-page:visible").hide('slide', {direction: 'left'}, 1, function() {
      $(".quote-page").eq(it-1).show('slide', {direction: 'right'}, 1).find("input:first").focus();
    });
    if(it>1) {
      $(".navprev").removeAttr("disabled");
    }
    if(it==4) {
      $(".navnext").removeAttr("disabled");
    }
  }

  // Search
  var timeout = null;
  var s_prev = "";

  $(document.body).on("keyup", "#srch_box, #customer_auto, .material_auto, #project_auto, #lead_auto, #quote_auto, #prods_auto, #dies_auto, #ac_documents", function(e){
    var $this = $(this);
    var t="all";
    var $results = $("#srch_results");
    if($(e.target).attr("id")=="customer_auto") {
      t="customer";
      $results=$("#cust_results");
    } else if($(e.target).hasClass("material_auto")) {
      t="material";
      if($(e.target).parents("td:first").find(".material_results").length>0) {
        $results=$(e.target).parents("td:first").find(".material_results");
      } else if($(e.target).parents(".form-group:first").find(".material_results").length>0) {
        $results = $(e.target).parents(".form-group:first").find(".material_results");
      } else {
        $results=$(".material_results");
      }
    } else if($(e.target).attr("id")=="project_auto") {
      t="project";
      $results=$("#proj_results");
    } else if($(e.target).attr("id")=="lead_auto") {
      t="lead";
      $results=$("#lead_results");
    } else if($(e.target).attr("id")=="dies_auto") {
      t="die";
      $results=$("#die_results");
    } else if($(e.target).attr("id")=="ac_documents") {
      t="doc_center";
      $results=$("#doc_results");
console.log(t);
    } else if($(e.target).attr("id")=="quote_auto") {
      t="quote";
      $results=$("#quote_results");
    } else if($(e.target).attr("id")=="prods_auto") {
      t='prods';
      $results=$("#prods_results");
    }
    if (timeout){ clearTimeout(timeout); }
    if (e.keyCode == 40 || e.keyCode == 39){ // down/right
      if ($results.is(":visible")){
        if($results.find(".result-item.active").length>0) {
          var i_search = $results.find(".result-item.active").index()+1;
          $(".result-item.active").removeClass("active");
          $results.find("a.result-item").eq(i_search).addClass("active");
        } else {
          $results.find(".result-item:first").addClass("active");          
        }
        return false;
      }
    } else if (e.keyCode == 38){ // up
      if ($results.is(":visible")){
        if($results.find(".result-item.active").length>0) {
          var i_search = $results.find(".result-item.active").index()-1;
          if(i_search < 0) {
            $("#srch_box").focus();
            $(".result-item.active").removeClass("active");
            return false;
          }
          $(".result-item.active").removeClass("active");
          $results.find("a.result-item").eq(i_search).addClass("active");
        } else {
          $results.find(".result-item:first").addClass("active");          
        }
        return false;
      }
    } else if (e.keyCode == 13 || e.keyCode == 9) {
      if ($results.is(":visible") && $results.find("tr.list-row-hover").index() > -1){
        $results.find("tr.list-row-hover").click();
        return false;
      }
    } else if (e.keyCode != 27){
      timeout = setTimeout(function(){ keyChange($this,t,$results); }, 1000);
    } else {
      endSearch(true);
    }
  });


//  $("#srch_box, #customer_auto, .material_auto").blur(function(){
  $(document.body).on("blur", "#customer_auto, .material_auto, #project_auto, #lead_auto, #quote_auto, #prods_auto, #dies_auto", function(e){
    endSearch(false);
  });

  $(".close-btn").click(function(e) {
    e.preventDefault();
    endSearch(false);
  })

  $(document.body).on("mouseover mouseout", ".srch_results tr", function(e) {
    if (e.type == 'mouseover') {
      $(".srch_results tr").removeClass("list-row-hover");
      $(this).addClass("list-row-hover");
    } else {
      $(".srch_results tr").removeClass("list-row-hover");
    }
  });

  $(document.body).on("click", ".srch_results tr.list-row-hover", function() {
    if($(this).parents(".srch_results").attr('id')=='cust_results') {
      $("#customer_auto").val($(this).attr("data-name"));
      $("input[name=client_id]").val($(this).attr("data-id"));
//alert($("input[name=client_id]").val()+"-"+$(this).attr("data-id"));

      if($(".clientcontact").length>0) {
//console.log("hi");
        getContacts($(this).attr("data-id"));
      }

      var d = $(this).attr("data-json");
      $.each($.parseJSON(d), function(key,value){
//console.log(key+": "+value);
        $(".form-control[name="+key+"]").val(value);
      })
    } else if($(this).parents(".srch_results").attr('id')=='lead_results') {
      $("#lead_auto").val($(this).attr("data-name"));
      $("input[name=leads_id]").val($(this).attr("data-id"));
    } else if($(this).parents(".srch_results").attr('id')=='die_results') {
      $("#dies_auto").val($(this).attr("data-name"));
      $("input[name=die_id]").val($(this).attr("data-id"));
    } else if($(this).parents(".srch_results").attr('id')=='quote_results') {
      $("#quote_auto").val($(this).attr("data-name"));
      $("input[name=wpq_id-ref]").val($(this).attr("data-id"));
      $("input[name=wpq_name-ref]").val($(this).attr("data-name"));
    } else if($(this).parents(".srch_results").attr('id')=='proj_results') {
      $("#project_auto").val($(this).attr("data-name"));
      $("input[name=la_wpp_id]").val($(this).attr("data-id"));
    } else if($(this).parents(".srch_results").attr('id')=='doc_results') {
      $("#doc_list").append('<li data-id="'+$(this).attr("data-id")+'">'+$(this).attr("data-name")+'<i class="fa fa-sort ml-auto"></i></li>');
      $( "#doc_list" ).sortable( "refresh" );
      return;
    } else if($(this).parents(".srch_results").attr('id')=='prods_results') {
      $("select[name=wpk_id]").val($(this).attr("data-id"));
      $("input#prods_auto").val($(this).attr("data-name"));
      $("input[name=wpqi_quantity]").focus();
    } else if($(this).parents(".srch_results").hasClass('material_results')) {
      var $p = $(this).parents(".srch_results").parents("table:first");
      if($p.hasClass('quote-table')) {
        var $p = $(this).parents(".srch_results").parents("td:first");
        $p.find("input[name*=description]").val($(this).find("td.icon-search").text() + ' - ' + $(this).attr("data-name"));
        $p.next().find("input.mat-cost").val($(this).attr("data-cost"));
        $p.parents("tr:first").find("input.extra-cost").val($(this).attr("data-cost"));
      } else if($p.hasClass('color-material')) {
        $p.find("input[name=base_material_name]").val($(this).attr("data-name"));
        $p.find("input[name=base_material]").val($(this).attr("data-id"));
      } else if($p.length ==0) { // add order modal OR customer color modal
        if($(this).parents("form#add_order").length > 0) {
          $(this).parents(".row:first").find(".material_auto").val($(this).attr("data-name"));
          $("input[name=material_id]").val($("input[name=material_id]").val()+","+$(this).attr("data-id"));
        } else {
          $(this).parents(".form-group:first").find(".material_auto").val($(this).attr("data-name"));
          var c = $(this).parents(".form-group:first").attr("id");
          $("input."+c).val($(this).attr("data-id"));
        }
      } else {
//console.log("here",$(this).attr("data-id"));
        $p.find("input[name^=material]").val($(this).attr("data-name"));
        $p.find("input[name^=cost]").val($(this).attr("data-cost"));
        $p.find("input[name^=mat_id]").val($(this).attr("data-id"));
        $p.find("input[name=pd_box]").val($(this).attr("data-id")).prop("checked",true);
        $p.find(".error").removeClass('error');
      }
    }
    endSearch(true);
  });




  var s_prev = "";

  function keyChange($elem,t,$results){
    //var string = $elem.val().replace(/[\\]+/g,"");
    var string = encodeURIComponent($elem.val());
    if (string == s_prev) return;
    s_prev = string;
    if (string == "" || string.length < 3){ endSearch(false); return; }
    if(t == 'prods') {
      var id = $elem.attr("wp_id");
    }
    $("#srch_loading").fadeIn(50);
    $.ajax({
      url: base_url+"includes/search.php?action=search&value="+string+"&t="+t+"&id="+id,
      success: function(data){
//console.log(data);
        $("#srch_loading").fadeOut(50);
        if(t=="all") {
          //$results.html(data).css("left", $elem.offset().left-($results.width()-$elem.width())+9);
          $results.html(data);
          $(".srch_holder").addClass("show");
          $("body").addClass("halt");
          if($(window).width<768) {
            $results.html(data).css({
              left: 0,
              width : "100%",
              "min-width": "100%"
            });
            
          }
        } else if($elem.hasClass("custcolor")){
          $results.html(data).css("left", "15px").css("top",40);
        } else if($elem.parents("#addGC").length>0){
          $results.html(data).css("left", "15px").css("top",$elem.position().top+52);
        } else if($elem.parents("#add_order").length>0){
          $results.html(data).css("left", "15px").css("top",$elem.position().top+52);
        } else if($elem.parents("#addactions").length>0){
          $results.html(data).css("left", "15px").css("top",$elem.offset().top-52);
        } else {
          $results.html(data).css("left", "15px").css("top",$elem.offset().top-80);
        }
        if (!$results.is(":visible")){
          $results.clearQueue().stop().slideDown(100);
        }
      }
    });
  }

  function endSearch(blur){
    s_prev = "";
    $("#srch_loading").hide();
    $(".srch_holder").removeClass("show");
    $("body").removeClass("halt");
    //$("#srch_box").val('');

    if ($(".srch_results").is(":visible")){
      $(".srch_results").delay(150).slideUp(200);
    }
  }

  $(".srch_holder").on("click",".results-filter",function() {
    $(".results-filter").removeClass("active");
    $(this).addClass("active");
    var t = $(this).data("type");
    $(".result-item").show();
    $(".result-item").not("."+t).hide();
  })


  $(".doc-table").on("click", '.doc-edit', function() {
    $t = $(this).parents("tr:first");
    $t.addClass("editing");
  })


  function readMore() {
    $("p.line-clamp").each(function() {
      if ($(this)[0].offsetHeight < $(this)[0].scrollHeight ||
          $(this)[0].offsetWidth < $(this)[0].scrollWidth) {
        $(this).parents("div:first").find(".read-more").show();
      } else {
        $(this).parents("div:first").find(".read-more").hide();
      }
    })
  }
  readMore();

  $(".read-more").click(function() {
    $(this).parents("div:first").find(".line-clamp").removeClass("line-clamp");
    $(this).remove();
  })


  $(".validate-btn").click(function() {
    var $f = $(this).parents("form:first");
    $(".req").each(function() {
      if($(this).val()=='') {
        $(this).addClass('error');
      }
    })
    if($(".error").length>0) {
      setMssg('Please complete all required fields');
      $(".error:first").focus();
      return false;
    } else {
      $f.submit();
    }
  })

  function getContacts(id) {
    $.ajax({
      url: base_url+"includes/ajax.php?action=get&type=clientcontacts&id="+id,
      success: function(data){
        $(".clientcontact").html(data);
      }
    });
  }

  // if($(".quote-total").length>0) {
  //   $(".quote-total").each(function() {
  //     var id = $(this).data("id");
  //     var $this = $(this);
  //     $.ajax({
  //       url: base_url+"includes/ajax.php?action=get&type=quotetotal&wpq_id="+id,
  //       success: function(data){
  //         $this.text(data);
  //       }
  //     });
  //   })
  // }

  if($(".lead-total").length>0) {
    $(".lead-total").each(function() {
      var id = $(this).data("id");
      var $this = $(this);
      $.ajax({
        url: base_url+"includes/ajax.php?action=get&type=leadstotal&wpq_id="+id,
        success: function(data){
//console.log(data);
          $this.text(data);
        }
      });
    })
  }

  $(".datepicker").datepicker({
    showAnim : "fadeIn",
    onSelect: function(dateText, inst) { 
      $(this).val(dateText).removeClass("error");
      $(this).change();
    }
  });

  $(".datepicker.today").datepicker("setDate", new Date());


  $(".sort-table").tablesorter({
    cssInfoBlock : "avoid-sort"
  });

  $(".quote_exclude").click(function(e) {
    e.preventDefault();
    var id = $(this).data("id");
    var t = parseInt($(this).data("value"));
    var value = parseFloat( $(this).data("quoteval").replace(/[^\d\.]/g,''));
    var $this = $(this);

    $.ajax({
      url: base_url+"includes/ajax.php?action=quote_exclude&id="+id+"&val="+t,
      success: function(data){
        if(data!='error') {
          if($this.parents("tr:first").hasClass("disabled")) {


            $(".repttotal").html((parseFloat( $(".repttotal").html().replace(/[^\d\.]/g,'') )+value).toLocaleString() );
            $this.data("value",1);
            $this.text("(excl)");
          } else {
            $(".repttotal").html((parseFloat( $(".repttotal").html().replace(/[^\d\.]/g,'') )-value).toLocaleString() );
            $this.data("value",0);
            $this.text("(incl)");
          }
          $this.parents("tr:first").toggleClass("disabled");
        }
      }
    });

  })


  $(".row").on("click", ".morematerial", function() {
    var $t = $(".mat-fields").clone().removeClass("mat-fields");
    $t.find("input").val('');
    $t.find("input[name^='qm_machcost']").val("10").attr("type","text");
    $t.find(".mat-perc,.mat-cost").text('');
    $t.insertBefore($(this).parents("tr:first"))
    $t.find("input[name^='qm_description']").focus();
  })


  $(".row").on("click", ".moreextra", function() {
    var it = $(this).attr("data-it");
    $(this).attr("data-it",parseFloat(it)+1);
    var $t = $(".extra-fields").clone().removeClass("extra-fields");
    $t.find("input").val('');
    $t.insertBefore($(this).parents("tr:first"))
    $t.find("input[name^='qe_description']").focus();
  })

  $(".row").on("click", ".moresecondary", function() {
    var $t = $(".sec-fields").clone().removeClass("sec-fields");
    $t.find("input").val('');
    $t.insertBefore($(this).parents("tr:first"))
    $t.find("input[name^='qs_description']").focus();
  })

  $(".wp-quote-save").click(function() {
    var error = 0;
    var $f = $(this).parents("form:first");
    $(".req").each(function() {
      if($(this).val()=='') {
        $(this).addClass('error');
        error++;
      }
    })
    
    if(error > 0) {
      setMssg('Please complete all required fields');
      $(".error:first").focus();
      return false;
    } else {
      var form = $("#wp-quotes-customer");
      $.ajax({
        url: base_url+"includes/ajax.php?action=save&type=customer",
        data: form.serialize(),
        method: "post",
        success: function(data){
  //console.log(data);
          window.location.href = base_url+"wallprotex/quotes/view/"+data+window.location.hash;
        }
      });

    }
  })

  $(".lengthonquoteform").click(function() {
    var d = 0;
    if($(this).is(':checked')) {
      d = 1;
    }
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=lengthonquoteform",
      data: {id: $this.data("id"),checked: d},
      method: "post",
      success: function(data){
        if(data == 1) {
          setMssg('Settings saved.');
        } else {
          setMssg('Database error.');
//console.log(data);
        }
      }
    });

  })

  $(".navnext").click(function() {
    var i=0;
    var eq=0;
    var min = 0;
    var max = $(".quote-page").length;
    var $this = $(this);

    $(".navprev").removeAttr("disabled");
    $(".quote-page").each(function() {
      if($(this).css("display")!="none") {
        eq = i;
        return false;
      }
      i++;
    })
    if(eq==(max-2)) {
      $(".navnext").attr("disabled","disabled");
    }

    if($this.hasClass("wp-next")) {
      if(eq==0) {
        var form = $("#wp-quotes-customer");
        $.ajax({
          url: base_url+"includes/ajax.php?action=save&type=customer",
          data: form.serialize(),
          method: "post",
          success: function(data){
//console.log(data);
            if(window.location.href.indexOf("add")>-1) {
              window.location.href = base_url+"wallprotex/quotes/edit/"+data+"#page2";
              $("input[name=wpq_id]").val(data);
            } else {

            }
          }
        });
      }
    }

    if(eq == (max-1)) {
      return false;
    } else {
      $(".quote-page:visible").hide('slide', {direction: 'left'}, 150, function() {
        $(".quote-page").eq(eq+1).show('slide', {direction: 'right'}, 150).find("input:first").focus();
      });
      window.location.hash = "page"+(eq+2);
    }
    var a = $(".qt-edit-btn").attr("href");

    var b = $(".qt-cancel-btn").attr("href");
    if(typeof a !== 'undefined' && a.indexOf("#")>-1) {
      a = a.substring(0,a.indexOf("#"));
    }
    if(typeof b !== 'undefined' && b.indexOf("#")>-1) {
      b = b.substring(0,b.indexOf("#"));
    }
    $(".qt-edit-btn").attr("href",a+window.location.hash);
    $(".qt-cancel-btn").attr("href",b+window.location.hash);
  })

  $(".navprev").click(function() {
    var i=0;
    var eq=0;
    $(".navnext").removeAttr("disabled");
    $(".quote-page").each(function() {
      if($(this).css("display")!="none") {
        eq = i;
        return false;
      }
      i++;
    })
    if(eq==1) {
      $(".navprev").attr("disabled","disabled");
    }

    if(eq==0) {
      return false;
    } else {
      $(".quote-page:visible").hide('slide', {direction: 'right'}, 150, function() {
        $(".quote-page").eq(eq-1).show('slide', {direction: 'left'}, 150);
      });
      window.location.hash = "page"+(eq);
    }
    var a = $(".qt-edit-btn").attr("href");
    var b = $(".qt-cancel-btn").attr("href");
    if(typeof a !== 'undefined' && a.indexOf("#")>-1) {
      a = a.substring(0,a.indexOf("#"));
    }
    if(typeof b !== 'undefined' && b.indexOf("#")>-1) {
      b = b.substring(0,b.indexOf("#"));
    }
    $(".qt-edit-btn").attr("href",a+window.location.hash);
    $(".qt-cancel-btn").attr("href",b+window.location.hash);
  })

  $(".acct-fields").on("click", ".qtyrow", function(e) {
    if($(e.target).hasClass('input-sm')) {
      return false;
    }
    if($(this).next().css("display")=='none') {
      $(this).next().slideDown(150);

    } else {
      $(this).next().slideUp(150);
    }
  })

  $(".importupload").click(function() {
    var importtable = $("input[name=importtable]").val();
    var file_data = $('.uploadedfile').prop('files')[0];
    var form_data = new FormData();                  
    form_data.append('file', file_data);
    form_data.append('importtable',importtable);

    $.ajax({
      url: base_url+"includes/ajax.php",
      dataType: 'text',
      cache: false,
      contentType: false,
      processData: false,
      data: form_data,                         
      type: 'post',
      beforeSend: function() {
        $(".mssg").html("<img src='"+base_url+"images/spinner.gif'> Please wait while this file is uploaded and imported...");
      },

      success: function(data){
//console.log(data);
        if(data=='') {
          $(".mssg").html("Your file was uploaded and imported.");
        } else {
          $(".mssg").html(data);
        }
      },

      error: function(jqXHR, textStatus, errorThrown) {
        $(".mssg").html("There was an error: " + errorThrown);
      }
    });    
  })

  $(".row").on("click",".acceptrec",function() {
    var $this=$(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=audit",
      data: {id: $this.attr("data-id"), source: $this.attr("data-table")},
      dataType: "html",
      success: function(data){
        $("<span class=''>Record Updated</span><br>").insertBefore($this.parents(".audittable"));
        $this.parents(".audittable").fadeOut("fast");
      }
    });
  })

  $(".confirmpassword").blur(function() {
    if($(this).val()==$(".setpassword").val()) {
      $(".mssg").text('');
    } else {
      $(".mssg").text('Your passwords must match');
    }
  })

  $(".setpasswordtbn").click(function() {
    if($(".confirmpassword").val()==$(".setpassword").val()) {
      $(this).parents("form").submit();
    } else {
      $(".mssg").text('Your passwords must match'); 
    }
  })
  $(".setpassword").focus(function() {
    $(".mssg").text('');
  })

  $(".overlay, .confirm-cancel").click(function() {
    $(".overlay").fadeOut("fast");
    $(".tr-target").removeClass('tr-target');
  });

  $(".confirmbox").click(function(e) {
    e.stopPropagation();
  });

  $(document.body).keydown(function(e) {
    var code = (e.keyCode ? e.keyCode : e.which);
    if(code==27) {
      if($(e.target).hasClass("top-search")) {
        return false;
      }
      $(".overlay").fadeOut("fast"); 
    }
  })

  $(".confirm-yes").click(function() {
    var $this=$(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {id: $this.attr("data-id"), action: $this.attr("data-action"), target: $this.attr("data-target"), field: $this.attr("data-field")},
      dataType: "html",
      success: function(data){
        if(data!="error") {
          if($this.attr("data-action")=='delete') {
            if($this.attr("data-target")=='clientcontacts') {
              $(".tr-target").parents("table:first").fadeOut("medium");
            } else if($this.attr("data-target")=='quotequantities') {
              $(".tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='quotematerials') {
              $(".tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='length') {
              location.href=base_url+'quotes/view/'+data;
            } else if($this.attr("data-target")=='dies') {
              location.href=base_url+'dies/';
            } else if($this.attr("data-target")=='wp_leads') {
              location.href=base_url+'wallprotex/leads/';
            } else if($this.attr("data-target")=='orders') {
              $(".tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='orders-ind') {
              location.href=base_url+'orders/';
            } else if($this.attr("data-target")=='dieimg') {
              $(".tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='equipmenttype') {
              location.href=base_url+"equipment-types/";
            } else if($this.attr("data-target")=='equipment') {
              location.href=base_url+"equipment/";
            } else if($this.attr("data-target")=='clientlocations' || $this.attr("data-target")=='clientcontacts') {
              $(".clientlocationwrapper.tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='customers') {
              location.href=base_url+"customers/";
            } else if($this.attr("data-target")=='wp_quote_items-kit') {
              $(".tr-target").fadeOut("medium");
              $("tr.quote-kit-prod-"+$this.attr("data-id")).fadeOut("medium");              
            } else if($this.attr("data-target")=='qc_waiver') {
              $(".tr-target").find("span").remove();
              $(".tr-target").find("strike").addClass("unstrike");
            } else if($this.attr("data-target")=='qc_bow') {
              $(".tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='qc_ff') {
              $(".tr-target").fadeOut("medium");
            } else if($this.attr("data-target")=='qc_color_observations' || $this.attr("data-target")=='qc_dimension_observations' || $this.attr("data-target")=='qc_profile_observations' 
              || $this.attr("data-target")=='qc_fitfunction_observations' || $this.attr("data-target")=='qc_bow_observations' || $this.attr("data-target")=='qc_length_observations') {
              location.reload();
            } else {
              $(".tr-target").fadeOut("medium");
            }
          } else if ($this.attr("data-action")=='duplicate') {
            location.reload();
          } else if($this.attr("data-action")=='unschedule') {
            location.href=base_url+"schedule/";
//console.log(data);
          }
          $(".confirmbtn").fadeOut("fast");
          $(".confirmtext").text(data);
          $(".overlay").delay(2000).fadeOut("fast");
        } else {
//console.log(data);
          $(".confirmtext").text("Looks like there was an issue with the database.  Please try again.");
          $(".overlay").delay(2000).fadeOut("fast");
        }
      }
    });
  })

  $("img.delete, .dellength, input.delete, .delete").click(function(e) {
    e.stopPropagation();
    e.preventDefault();
    if($(this).attr("data-type")=='dieimg') {
      var $t = $(this);
      $(this).parents("div:first").addClass('tr-target');
    } else if($(this).attr("data-type")=='length' || $(this).attr("data-type")=='customer' || $(this).attr("data-type")=='order-ind') {
      var $t = $(this);
    } else if($(this).attr("data-type")=='leads' || $(this).attr("data-type")=='equiptype' || $(this).attr("data-type")=='equip') {
      var $t = $(this);
    } else if($(this).attr("data-type")=='quotematerials') {
      var $t = $(this).parents("tr:first");
      $t.addClass('tr-target');
      $t.next("tr.bottom-border").addClass('tr-target');

    } else if($(this).attr("data-type")=='quotequantities') {
      var $t = $(this).parents("tr.acct");
      $t.addClass('tr-target');
      $t.prev("tr.qtyrow").addClass('tr-target');
    } else if($(this).attr("data-type")=='clientlocations' || $(this).attr("data-type")=='clientcontacts') {
      var $t = $(this).parents(".info:first");
      $(this).parents(".clientlocationwrapper:first").addClass("tr-target");
    } else if($(this).attr("data-type")=='qc_reading') {
      var $t = $(this);
    } else if($(this).attr("data-type")=='die') {
      var $t = $(this);
    } else if($(this).attr("data-type")=='qc_ff') {
      var $t = $(this).parents(".card:first");
      $(".ff_item[data-id="+$(this).attr('data-id')+"]").addClass("tr-target");
    } else {
      var $t = $(this).parents("tr:first");
    }
    var name = $t.attr("data-name");
    if(name==undefined || name=='') {
      name = "this";
    }
    $t.addClass('tr-target');
    $(".confirmtext").text("Are you sure you want to delete "+name+"?");
    $(".confirmbtn").show();
    $(".confirm-yes").attr("data-id",$t.attr("data-id")).attr("data-action","delete").attr("data-target",$t.attr("data-table"));
    $(".overlay").fadeIn("fast");
  })

  $(".completejob").click(function(e) {
    e.preventDefault();
    var $t = $(this);
    $(".confirmtext").text("Are you sure you want to mark this job complete?");
    $(".confirmbtn").show();
    $(".confirm-yes").attr("data-id",$t.attr("data-id")).attr("data-action","complete").attr("data-target",$t.attr("data-table"));
    $(".overlay").fadeIn("fast");

  })

  $(".image.remove").click(function() {
    $("img[data-id="+$(this).attr("data-id")+$(this).attr("data-target")+"]").addClass("tr-target");
    $(".confirmtext").html("Are you sure you want to remove this image?<br><img src='"+$(this).attr("data-src")+"' style='width:100%'>");
    $(".confirmbtn").show();
    $(".confirm-yes").attr("data-id",$(this).attr("data-id")).attr("data-action","delete").attr("data-target",$(this).attr("data-table")).attr("data-field",$(this).attr("data-target"));
    $(".overlay").fadeIn("fast");
  });

  $('#imageModal').on('show.bs.modal', function (e) {
    var $this = $(e.relatedTarget);
    if($this.attr("data-table") == 'qc_fitfunction_images') {
      $(".caption").show();
    } else {
      $(".caption").hide();
    }
    $("input[name=table]").val($this.attr("data-table"));
    $("input[name=table_field]").val($this.attr("data-field"));
    $("input[name=table_id]").val($this.attr("data-id"));
    $("input[name=id_name]").val($this.attr("data-id-name"));
  })  

  $(".duplicate-quote").click(function() {
    var $t = $(this).parents("tr:first");
    $t.addClass('tr-target');
    $(".confirmtext").text("Are you sure you want to overwrite this quote with the items from quote "+$("input[name=wpq_name-ref]").val()+"?");
    $(".confirmbtn").show();
    $(".confirm-yes").attr("data-id",$("input[name=wpq_id-ref]").val()).attr("data-action","duplicate").attr("data-target",$("input[name=wpq_id]").val());
    $(".overlay").fadeIn("fast");

  })

  $(".line-status").click(function() {
    $(this).toggleClass("open");
  })
  
  $(".line-status-btn").click(function(e) {
    e.preventDefault();
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {
        action: 'line-status',
        id: $this.attr("data-lineid"), 
        sched_id: $this.attr("data-schedid"), 
        hue_id: $this.attr("data-hueid"),
        state: $this.attr("data-state"),
        hue: $this.attr("data-hue"),
        status: $this.attr("data-status"),
        interval: $this.attr("data-interval"),
        color: $this.attr("data-color")
      },
      dataType: "html",
      success: function(data){
        setMssg(data);
        $(".line-status-btn").removeClass("active");
        $this.addClass("active");
        var top = '#ddd';
        var mid = '#ddd';
        var bot = '#ddd';
        if($this.attr("data-status") == 'Set Up' || $this.attr("data-status") == 'Start Up/Restart' || $this.attr("data-status") == 'Tear Down' || $this.attr("data-status") == 'Not Saving' || $this.attr("data-status") == 'Shutdown') {
          top = 'red';
        }
        if($this.attr("data-status") == 'Set Up' || $this.attr("data-status") == 'Start Up/Restart' || $this.attr("data-status") == 'Tear Down' || $this.attr("data-status") == 'Shutdown') {
          mid = 'yellow';
        }
        if($this.attr("data-status") == 'Set Up' || $this.attr("data-status") == 'Start Up/Restart' || $this.attr("data-status") == 'Tear Down' || $this.attr("data-status") == 'Saving' || $this.attr("data-status") == 'Shutdown') {
          bot = 'green';
        }

        $(".status-light .status-top").css("background",top);
        $(".status-light .status-mid").css("background",mid);
        $(".status-light .status-bottom").css("background",bot);
        // setup, tear down - white
        // saving - green
        // start up, restart, shut down - orange
        // not-saving - red
        // off - off

      }
    })
  })
  $(".line_operator").change(function() {
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {
        action: 'line-operator',
        id: $this.attr("data-lineid"), 
        op_id: $this.val()
      },
      dataType: "html",
      success: function(data){
//console.log(data);
        setMssg(data);
      }
    })

  });

  $(".activeJob").click(function(e) {
    var action = 'activeJob';

    $(".activeJob").prop('checked', false);
    $(this).prop('checked', true);

    $(".line-status-btn").attr("data-schedid", $(this).attr("data-id"));

    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {
        action: action,
        id: $this.attr("data-id"),
        line: $this.attr("data-line")
      },
      dataType: "html",
      success: function(data){
//console.log(data);
        setMssg(data);
      }
    })
  });


  $(".needBoxes").click(function(e) {
    //e.preventDefault();
    var action = 'needBoxes';
    if(!$(this).prop('checked')) {
      var action = 'clearBoxes';
    }

    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {
        action: action,
        id: $this.attr("data-id")
      },
      dataType: "html",
      success: function(data){
//console.log(data);
        setMssg(data);
      }
    })
  })

  $(".cancelBoxes").click(function(e) {
    //e.preventDefault();
    var action = 'cancelBoxes';

    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {
        action: action,
        id: $this.attr("data-id")
      },
      dataType: "html",
      success: function(data){
        setMssg(data);
        $(".needBoxes[data-id="+$this.attr("data-id")+"]").prop("checked",false);
      }
    })
  })

  $(".clearBoxes").click(function(e) {
    //e.preventDefault();
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {
        action: 'clearBoxes',
        id: $this.attr("data-id")
      },
      dataType: "html",
      success: function(data){
//console.log(data);
        if(data=='Boxes Fulfilled.') {
          $this.parents(".col-12:first").fadeOut("medium");
        }
        setMssg(data);
      }
    })
  })


  $("img.edit").click(function(e) {
    var $t = $(this).parents("table:first");
    if($t.length==0 && $(this).parents("div.info:first").attr('data-table')=="clientlocations") {
      var $t = $(this).parents("div.locationinfo:first");
    }
    if($t.length==0 && $(this).parents("div.info:first").attr('data-table')=="clientcontacts") {
      var $t = $(this).parents("div.contactinfo:first");
    }
    var $this = $(this);
    e.stopPropagation();
    if($(this).parents("div.info:first").attr('data-table')=="clientcontacts") {
      $("#addcontact").modal();
      $("select[name=fieldtype] > option").removeAttr('disabled');
      $("#addcontact input[name=cc_id]").val($this.parents("div.info:first").attr("data-id"));
      $("#addcontact input[name=cc_contactname]").val($t.find("div.cc_contactname").attr("data-val"));
      $("#addcontact input[name=cc_contacttitle]").val($t.find("div.cc_contacttitle").attr("data-val"));
      $("#addcontact input[name=cc_contactphone]").val($t.find("div.cc_contactphone").attr("data-val"));
      $("#addcontact input[name=cc_contactemail]").val($t.find("div.cc_contactemail").attr("data-val"));
      $("#addcontact select[name=cc_cl_id]").val($t.find("div.cc_cl_id").attr("data-val"));

      $("#addcontact textarea[name=cc_contactnotes]").val($t.find("div.cc_contactnotes").attr("data-val"));
      if($t.find(".customrow").length>0) {
        var fields = $.parseJSON($t.find(".customrow:first").attr("data-val"));

        for (var i = 0; i < fields.length; i++) {
          var tr = '<tr class="customrow"><td>' + fields[i].name + "</td><td><input type='"+fields[i].type+"' name='customfield[]' value='"+fields[i].value+"' data-sort='"+fields[i].sort+"' data-name='"+fields[i].name+"' data-type='"+fields[i].type+"' class='form-control input-sm' placeholder='"+fields[i].name+"'></td></tr>";
          $(tr).insertBefore($("#addcontact .fieldtypes"));
          $("select[name=fieldtype] option[value='"+fields[i].name+"']").attr("disabled","disabled");
        }
        $("select[name=fieldtype] option:not([disabled])").first().attr("selected", "selected");
      }
    }

    if($(this).parents("div.info:first").attr('data-table')=="clientlocations") {
      $("#addlocation").modal();
      $("#addlocation input[name=cl_id]").val($this.parents("div.info:first").attr("data-id"));
      $("#addlocation input[name=cl_name]").val($t.find("div.cl_name").attr("data-val"));
      $("#addlocation input[name=cl_address1]").val($t.find("div.cl_address1").attr("data-val"));
      $("#addlocation input[name=cl_address2]").val($t.find("div.cl_address2").attr("data-val"));
      $("#addlocation input[name=cl_city]").val($t.find("div.cl_city").attr("data-val"));
      $("#addlocation select[name=cl_state]").val($t.find("div.cl_state").attr("data-val"));
      $("#addlocation input[name=cl_zipcode]").val($t.find("div.cl_zipcode").attr("data-val"));
      $("#addlocation textarea[name=cl_notes]").val($t.find("div.cl_notes").attr("data-val"));

    }
  })

  $("img.editqty").click(function(e) {
    var $this = $(this);
    e.stopPropagation();
    var $p = $("#editqty");
    $p.find("input[name=newqty]").val($this.attr("data-qty")).focus();
    $p.find("input[name=wpqi_id]").val($this.parents("tr:first").attr("data-id"));
    $p.modal();
    $p.find("input[name=newqty]").select().focus();

  })

  $('#addcontact').on('hidden.bs.modal', function () {
    $("select[name=fieldtype] > option").removeAttr('disabled');
    $("select[name=fieldtype]").prop('selectedIndex',0);
    $("#addcontact input[name=customstring]").val('');
    $("#addcontact input[name=cc_id]").val('0');
    $("#addcontact input[type=text]").each(function() {
      $(this).val('');
    })
    $("#addcontact textarea").each(function() {
      $(this).val('');
    })
    $('#addcontact').find('.customrow').remove();
  })

  $("img.password").click(function(e) {
    e.stopPropagation();
    $(this).parents("tr:first").addClass('tr-target');
    $(".confirmtext").text("Are you sure you want to perform a password reset for "+$(this).parents("tr:first").attr("data-name")+"?");
    $(".confirm-yes").attr("data-id",$(this).parents("tr:first").attr("data-id")).attr("data-action","passwordreset").attr("data-target","users");
    $(".overlay").fadeIn("fast");
  })

  $(".add-breaks").click(function() {
    $(".pr-breaks").show();
    $(".pr-one").hide();
    $(".pr-one").find("input").val('');
  })

  $(".rem-breaks").click(function() {
    $(".pr-breaks").hide();
    $(".pr-breaks").find("input").val('');
    $(".pr-one").show();
  })

  /* calculation formulas */
  function updateQtyCalcs($elem) {
    $(".acct-fields").each(function() {
      var ptlen = $(this).attr("data-length");
      if($elem) {
        var $this = $elem;
      } else {
        var $this = $(this);
      }

      if($(this).find($elem).length < 1 && $elem !== undefined) {
        return;
      }

      $this.find(".qty-field").each(function() {
        if($(this).val()!='' && $(this).val()>0) {
          var $parent = $(this).parents(".acct-fields:first");
          var cl=$(this).attr("data-fieldname");
          var totft = $(this).val();
          var qty = parseFloat($(this).val()/ptlen*12);
          var machhr = parseFloat($("input[name=quote_directmachine]").val());
          var machhrtot = machhr;
          var partwt = 0;

          $("input[name^='qm_machcost']").each(function() {
            if($(this).val()!='') {
              machhrtot = machhrtot + parseFloat($(this).val());
            }
          })

          $(".mat-qty").each(function() {
            if($(this).val()!='') {
              partwt = partwt + parseFloat(nan($(this).val()));
            }
          })

          partwt = (partwt/12*ptlen);
          var lbs = (qty*partwt/1000*2.205);

          var ftmn=100000;
          $(".mat-ftmin").each(function() {
            if($(this).html()!='' && parseFloat($(this).html())>0) {
              if(parseFloat($(this).html())<ftmn) {
                ftmn = parseFloat($(this).html());
              }
            }
          })

          var ptmin = (ftmn/ptlen*12);

          var pthr = (ptmin*60);

          var ratelbhr = (pthr/(453.592/partwt));

          var tothr = (lbs/ratelbhr).toFixed(1);

          var plas = parseFloat($(".mat-tot").html())*lbs;
//          var extra = (parseFloat($(".extra-total").html())*qty).toFixed(2);
//          var sec = (parseFloat($(".sec-total").html())*qty).toFixed(2);
          var extra = parseFloat($(".extra-total").html())*totft;
          var sec = parseFloat($(".sec-total").html())*totft;

          var pack = parseFloat($(".pack-tot").html())*totft;
//console.log($(".pack-tot").html(),totft);
          var machcost = (lbs/ratelbhr)*machhr;
          var setup = $("input[name=quote_setup]").val()*machhr;

          $this.find("."+cl).text(qty);
          $(this).find("."+cl+'-qtycalc').text(qty.toFixed(0));
          $parent.find(".quote_partweight").text(partwt.toFixed(2));
          $parent.find(".quote_ratelbhr").text(ratelbhr.toFixed(2));
          $parent.find("."+cl+"-lbs").text(nan(lbs.toFixed(2)));
          $parent.find("."+cl+"-ftmin").text(nan(ftmn));

          $parent.find("."+cl+"-tothr").text(nan(tothr));
          $parent.find("."+cl+"-ptmin").text(nan(ptmin.toFixed(2)));
          $parent.find("."+cl+"-pthr").text(nan(pthr.toFixed(2)));

          $parent.find("."+cl+"-plastic").text(nan(plas.toFixed(2)));
          $parent.find("."+cl+"-extra").text(nan(extra.toFixed(2)));
          $parent.find("."+cl+"-sec").text(nan(sec.toFixed(2)));

          $parent.find("."+cl+"-pack").text(nan(pack.toFixed(2)));
          var dir = (parseFloat(plas)+parseFloat(extra)+parseFloat(sec)+parseFloat(pack)).toFixed(2);
          var dir_raw = parseFloat(plas)+parseFloat(extra)+parseFloat(sec)+parseFloat(pack);
//          $this.find("."+cl+"-direct").text((parseFloat($this.find("."+cl+"-plastic").html())+parseFloat($this.find("."+cl+"-extra").html())+parseFloat(nan($this.find("."+cl+"-sec").html()) +parseFloat(nan($this.find("."+cl+"-pack").html())) )).toFixed(2));
          $parent.find("."+cl+"-direct").text(dir);

          var extramach = (machhrtot-machhr)*tothr;

          $parent.find("."+cl+"-machcost").text(nan(machcost.toFixed(2)));
          $parent.find("."+cl+"-setup").text(nan(setup.toFixed(2)));
          $parent.find("."+cl+"-extramach").text(nan(extramach.toFixed(2)));
          var opexp = (parseFloat(machcost)+parseFloat(setup)+parseFloat(extramach)).toFixed(2);
          var opexp_raw = parseFloat(machcost)+parseFloat(setup)+parseFloat(extramach);
          $parent.find("."+cl+"-opexp").text(opexp);

          $parent.find("."+cl+"-totalcost").text((parseFloat($parent.find("."+cl+"-opexp").html())+parseFloat($parent.find("."+cl+"-direct").html())).toFixed(2));

          var pricem = ($parent.find("."+cl+"-totalcost").html()/qty*1000).toFixed(2);
          var pricee = ($parent.find("."+cl+"-totalcost").html()/qty).toFixed(3);
//console.log($this.find("."+cl+"-totalcost").html());
          $this.find("."+cl+"-pricee").text(nan(pricee));
          var costft = (pricee/ptlen*12).toFixed(3);
//console.log(costft);
          $this.find("."+cl+"-pricem").text(nan(costft));
          var addsetup = tothr*.1;

          var amorttot = 16*machhr;
          var amort = amorttot/qty;

          var salessub = parseFloat(amort) + parseFloat(pricee);

          var mach = ((parseFloat(machcost)+parseFloat(setup))/qty)+((addsetup*machhr)/qty);



          //if($("input[name=lock]:checked").val()=='price' && $this.find("input."+cl+"-salesprice").length > 0) {    // margin
          if($("input[name=lock]:checked").val()=='price') {    // change margin
            var salesprice = parseFloat($this.find("."+cl+"-salesprice").val());
//console.log(salesprice);
            var totalprice = parseFloat(salesprice*qty);
            var margin = (((opexp_raw - (totalprice - dir_raw)) / -(totalprice - dir_raw))*100).toFixed(2);
//console.log(margin);
            $this.find("input."+cl+"-gm").val(margin);
          } else {  // preserve margin
            var margin = parseFloat($this.find("input."+cl+"-gm").val());
            //var salesprice = (mach/((100-margin)/100))+(pricee-mach);
            var salesprice = ((opexp_raw/((100-margin)/100))+dir_raw)/qty;
            $this.find("."+cl+"-salesprice").val(salesprice.toFixed(3));
//console.log(salesprice);
          }
          
//console.log(salesprice);

          var gm = ((salesprice*qty-$parent.find("."+cl+"-totalcost").html())).toFixed(2);

          var gmp = ((salesprice-pricee)/salesprice*100).toFixed(3);

          $this.find("."+cl+"-gm").text(gm);
          $this.find("."+cl+"-gmp").text(gmp);

          $this.find("."+cl+"-costpt").text(pricee);
          $this.find("."+cl+"-costft").text(costft);
//console.log($this);
          if($this.find("input."+cl+"-saleprice").length > 0) {
            $this.find("."+cl+"-saleprice").val(nan(salesprice).toFixed(3));
          } else {
            $this.find("."+cl+"-saleprice").text(nan(salesprice).toFixed(3));
          }

        }
      })
      
    })
  }

  $("input[name=lock]").on("change", function() {
    if($("input[name=lock]:checked").val() == 'price') {
      $("input.qty-gm").prop("readonly", true);
      $("input.qty-salesprice").prop("readonly", false);
    } else { // margin
      $("input.qty-gm").prop("readonly", false);
      $("input.qty-salesprice").prop("readonly", true);
    }
  })

  $(".acct-fields").on("blur", ".qty-salesprice", function() {
    var $this = $(this);
    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs($this.parents(".qtyrow:first"));
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  });


  $(".acct-fields").on("blur", ".qty-field", function() {
    var df = $(this).attr("data-fieldname");
    var $this = $(this);

    $(".acct-fields").each(function() {
      $(this).find("input[data-fieldname='"+df+"']").val($this.val());
    })
    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs($this.parents(".qtyrow:first"));
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  })

  $(".acct-fields").on("blur", ".qty-gm", function() {
    var df = $(this).attr("data-fieldname");
    var $this = $(this);

    $(".acct-fields").each(function() {
      $(this).find("input[data-fieldname='"+df+"']").val($this.val());
    })
    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs($this.parents(".qtyrow:first"));
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  })

  function nan(n,i) {
    if(i==undefined) {
      i=0;
    }
    if(isNaN(n)) {
      var t = 0;
      return t.toFixed(i);
    } else {
      return n;
    }

  }

  $("input[name=quote_partweight], input[name=quote_partlength], input[name=quote_rate], input[name=quote_setup], input[name=quote_directmachine]").blur(function() {
    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs();
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  })

  $(".row").on("blur", ".mat-inp", function() {
   $(this).parents("table:first").find("tr").each(function() {
      var $tr = $(this);

      if($tr.find("input[name^='qmc_ldr']").val()!='' && $tr.find("input[name^='qmc_ldr']").val()!=undefined) {
        var t = (100/$tr.find("input[name^='qmc_ldr']").val()).toFixed(2);
        $tr.find(".mat-perc").text(nan(t,2));

        var eq = $tr.index()-1;
        var p = $(this).parents("table:first").find("tr:eq("+eq+")").find(".mat-perc").text();

        var c = (t*$tr.find(".mat-cost").val()*p/10000).toFixed(3);
        $tr.find(".mat-costpart").text(nan(c,3));
      } else {
        var tot = 0;
        // find total part weight
        $(".mat-qty").each(function() {
          if($(this).val()!='') {
            tot = tot+parseInt(nan($(this).val()),10);
          }
        })

        var f = ($tr.find("input[name^='qm_grft']").val()/453.592);
        f = $tr.find("input[name^='qm_machspeed']").val()/f;
        f = (f/60).toFixed(2);
        $tr.find(".mat-ftmin").text(nan(f,2));
        
        var t = ($tr.find("input[name^='qm_grft']").val()/tot*100).toFixed(2);
        $tr.find(".mat-perc").text(nan(t,2));

        var c = (t*$tr.find(".mat-cost").val()/100).toFixed(3);

        $tr.find(".mat-costpart").text(nan(c,3));
      }
      
    })

    var tt = 0;
    $(".mat-costpart").each(function() {
      if(isNaN(tt)) {

      } else {
        tt = tt+parseFloat($(this).text());
      }
    })

    $(".mat-tot").text(tt.toFixed(3));
    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs();
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  });

  $(".row").on("blur", ".extra-inp", function() {
    var $tr = $(this).parents("tr:first");

    var type = $tr.find("select").val();

    if(type=='foot') {
      var t = ($tr.find("input[name^='qe_unitperunit']").val() * $tr.find("input[name^='qe_costperunit']").val()).toFixed(3);
      $tr.find(".extra-sub").text(nan(t));
    } else if(type=='unit') {
      var t = ($tr.find("input[name^='qe_costperunit']").val() / $tr.find("input[name^='qe_unitperunit']").val()).toFixed(3);
      $tr.find(".extra-sub").text(nan(t));
    } else {
      var t = ($tr.find("input[name^='qe_unitperunit']").val() * $tr.find("input[name^='qe_costperunit']").val() / $(".qty1-pthr").text()).toFixed(3);
      $tr.find(".extra-sub").text(nan(t));
    }

    var tot = 0;
    $(".extra-sub").each(function() {
//console.log("this");
      if(isNaN(tot) || $(this).text()=='') {
      } else {
        tot = tot+parseFloat($(this).text());
      }
    })
    $(".extra-total").text(tot.toFixed(3));

    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs();
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  });


  $(".row").on("blur", ".sec-inp", function() {
    var $tr = $(this).parents("tr:first");
    var t = ($tr.find("input[name^='qs_unitperunit']").val() * $tr.find("input[name^='qs_costperunit']").val()).toFixed(3);
    $tr.find(".sec-sub").text(nan(t));

    var tot = 0;
    $(".sec-sub").each(function() {
      if(isNaN(tot) || $(this).text()=='') {
      } else {
        tot = tot+parseFloat($(this).text());
      }
    })
    $(".sec-total").text(tot.toFixed(3));

    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs();
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  });

  $(".row").on("change", ".qp_quantity", function() {
    if($(this).val()==1) {
      $(".pack-tot").text(0.000);
      updateQtyCalcs();
      return false;
    } else {
      var ftmn=100000;
      $(".mat-ftmin").each(function() {
        if($(this).html()!='' && parseFloat($(this).html())>0) {
          if(parseFloat($(this).html())<ftmn) {
            ftmn = parseFloat($(this).html());
          }
        }
      })

      var t = (20*($(this).val()-1)/60/ftmn);

      $(".pack-tot").text(t.toFixed(3));

      updateQtyCalcs();
      
    }

  })

  $(".updcalc").click(function() {

    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs();
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  })

  function setMssg(mssg) {
    $(".mssgbox").hide().clearQueue().text(mssg).fadeTo("medium",1).delay(5000).fadeOut("medium");
  }

  $("table").on("keydown", ".error", function() {
    $(this).removeClass('error');
  });

  $(".saveqt").click(function() {
    var $this=$(this);
    var form = $('#addquotefrm');
//console.log(form.serialize());
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=quote",
      data: form.serialize(),
      dataType: "html",
      type:'post',
      success: function(data){
//console.log(data);
        if(data!='') {
          location.href=base_url+'quotes/view/'+data;
        }
      }
    });
  })

  $(".creatept").click(function() {
    var $this=$(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=createpart",
      data: {id: $this.attr("data-id"), length: $this.attr("data-length")},
      dataType: "html",
      type:'post',
      success: function(data){
        if(data!='') {
//console.log(data);
          location.href=base_url+'part/view/'+data;
        }
      }
    });
  })

  $(".approval-check").change(function() {
    if($(this).prop('checked')) {
      $("#approvalModal .approved").removeClass("d-none");
      $("#approvalModal .unapproved").addClass("d-none");
    } else {
      $("#approvalModal .unapproved").removeClass("d-none");
      $("#approvalModal .approved").addClass("d-none");
    }
    $('#approvalModal').modal('toggle');
  })

  $(".approval-btn").click(function() {
    if($(this).data("action")=='undo') {
      if(!$('.approval-check').prop('checked')) {
        $('.approval-check').prop('checked',true);
      } else {
        $('.approval-check').prop('checked', false);
      }
    }
    $('#approvalModal').modal('toggle');
  })

  $(".savepart").click(function() {
    var $this=$(this);
    var form = $('#partform');
    var id = $(this).data("id");
//console.log(form.serialize());
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=checkpartnumber&id="+id,
      data: form.serialize(),
      dataType: "html",
      type:'post',
      success: function(data){
//console.log(data);
        $(".part-error").remove();
        if(data!='') {
          var $m = $("<span class='part-error'>This part number is already in use.</span>");
          $("input[name=part_number]").addClass('error');
          $("input[name=part_number]").parents("td:first").append($m);
        }
      }
    });

    form.find(".req").each(function() {
      if($(this).val()=='') {
        $(this).addClass('error');
      }
    })

    if($(".error").length>0) {
      setMssg('Please complete all required fields');
      $(".error:first").focus();
      return false;
    }

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=savepart",
      data: form.serialize(),
      dataType: "html",
      type:'post',
      success: function(data){
//console.log(data);return;
        if(data!='') {
          location.href=base_url+'part/view/'+data;
        }
      }
    });
  })


  $(".actionbtn").click(function(e) {
    e.stopPropagation();
  });

  $(".quotepreview").click(function(e) {
    e.preventDefault();
    e.stopPropagation();
    $.fancybox.open( $(this).attr("href"), {
        type: "iframe",
        autoSize: false,
        width: 950,
        height: '90%',
        keys: {
          close  : [27] // escape key
        }
      } 
    );
  });

  $(".fb-docs").fancybox({
    type: "iframe",
    autoSize: true,
    nextClick: false,
    arrows: false,
    iframe: {
      preload: false // fixes issue with iframe and IE
    },
    keys: {
      close  : [27] // escape key
    }
  })

  $(".fb").fancybox({
    autoSize: true,
    afterShow: function() {
      $(".fancybox-wrap").find("input[type=text]:first").focus();
    }
  })

  $(".closefb").click(function() {
    if($(this).hasClass('cc')) {
      $(".fancybox-wrap").find("input[name=cc_id]").val(0);
      $(".fancybox-wrap").find("input[type=text]").each(function() {
        $(this).val('');
      });
    }
    $.fancybox.close();
  })

  $(".qladd").click(function() {
    $(".qlform").slideDown(250, function() {
      $(".qlform input[type='text']").focus();
    });
  })

  $(".qlhide").click(function() {
    $(".qlform").slideUp(250);
  })

  $(".qllength").not(".qladd").click(function() {
    var eq = $(this).index();
    $(".acct-fields").hide();
    $(".acct-fields").eq(eq).show();
    $(".qllength").css("background","#ffffff");
    $(this).css("background","#f9f9f9");
  })

  $(".addpricebreak").click(function() {

    var row = '<tr class="qtyrow" data-it="REP"><td>'+
      '<input type="text" name="qq_quantity[]" value="" size="6" placeholder="Qty" required="" data-fieldname="qtyREP" class="form-control qty-field input-sm qtyREP" id=""></td>'+
    '<td><span class="qtyREP-qtycalc"></span></td>'+
    '<td><input type="text" name="qq_gm[]" value="" size="6" placeholder="GM%" required="" data-fieldname="gmREP" class="form-control input-sm qty-gm qtyREP-gm" id="">%</td>'+
    '<td><span class="qtyREP-costpt"></span></td>'+
    '<td><span class="qtyREP-costft"></span></td>'+
    '<td><span class="qtyREP-saleprice"></span></td>'+
    '</tr>'+
    '<tr class="acct"><td></td><td colspan="4">'+
      '<table class="table tableborder table-condensed sum-table">'+
        '<tbody><tr><td>Part Weight In Grams</td><td class="quote_partweight"></td></tr>'+
        '<tr><td>Rate In Pounds Per Hour</td><td class="quote_ratelbhr"></td></tr>'+
        '<tr><td>Total Pounds:</td><td class="qtyREP-lbs"></td></tr>'+
        '<tr><td>Feet Per Minute:</td><td class="qtyREP-ftmin"></td></tr>'+
        '<tr><td>Parts Per Hour:</td><td class="qtyREP-pthr"></td></tr>'+
        '<tr><td>Parts Per Minute:</td><td class="qtyREP-ptmin"></td></tr>'+
        '<tr><td>Total Hours:</td><td class="qtyREP-tothr"></td></tr>'+
        '<tr><td colspan="2">&nbsp;</td></tr>'+
        '<tr><td colspan="2"><b>Direct Costs</b></td></tr>'+
        '<tr><td>Plastic:</td><td class="qtyREP-plastic al-right"></td></tr>'+
        '<tr><td>Extra:</td><td class="qtyREP-extra al-right"></td></tr>'+
        '<tr><td>Secondary:</td><td class="qtyREP-sec al-right"></td></tr>'+
        '<tr><td>Packers:</td><td class="qtyREP-pack al-right"></td></tr>'+
        '<tr class="subtotalsrow"><td><b>Direct Costs Total:</b></td><td class="qtyREP-direct al-right emph"></td></tr>'+
        '<tr><td colspan="2">&nbsp;</td></tr>'+
        '<tr><td colspan="2"><b>Operating Expense</b></td></tr>'+
        '<tr><td>Machine Cost:</td><td class="qtyREP-machcost al-right"></td></tr>'+
        '<tr><td>Set-Up Cost:</td><td class="qtyREP-setup al-right"></td></tr>'+
        '<tr><td>Extra Machine Cost:</td><td class="qtyREP-extramach al-right"></td></tr>'+
        '<tr class="subtotalsrow"><td><b>Operating Expense Total:</b></td><td class="qtyREP-opexp al-right emph"></td></tr>'+
        '<tr><td colspan="2">&nbsp;</td></tr>'+
        '<tr class="totalsrow"><td><b>Total Cost:</b></td><td class="qtyREP-totalcost al-right emph"></td></tr>'+
        '<tr><td colspan="2">&nbsp;</td></tr>'+
        '<tr><td><b>Gross Margin %:</b></td><td class="qtyREP-gmp al-right emph"></td></tr>'+
        '<tr><td><b>Gross Margin:</b></td><td class="qtyREP-gm al-right emph"></td></tr>'+
        '<tr><td colspan="2">&nbsp;</td></tr>'+
        '<tr><td><b>Price/Foot:</b></td><td class="qtyREP-pricem al-right emph"></td></tr>'+
        '<tr><td><b>Cost Each:</b></td><td class="qtyREP-pricee al-right emph"></td></tr>'+
      '</tbody></table></td><td colspan="1"></td>'+
    '</tr>';


    var it = $(".acct-fields").attr("data-breaks");
    var itnew = (parseFloat(it)+1);
//console.log(it,itnew);
    $(".acct-fields").attr("data-breaks",itnew);
    row = row.replace(/REP/g,itnew);
//console.log(row);
    $(row).insertAfter($(".acct-fields").find('.acct:last'));

    $("input.qty"+itnew).val('').focus();
    setTimeout(function(){  
      $("#costs-table-wrapper").toggleClass("working");
      updateQtyCalcs();
    }, 10);
    $("#costs-table-wrapper").toggleClass("working");

  })

  $(".dieimg, .overicon").hover(function() {
    $(".dieimg").clearQueue().fadeTo("fast",.3);
    $(".dieimg").clearQueue().parent().find(".overicon").fadeTo("fast",1);
  }, function() {
    $(".dieimg").clearQueue().fadeTo("fast",1);
    $(".dieimg").clearQueue().parent().find(".overicon").fadeTo("fast",0);
  })

  var fixHelper = function(e, ui) {
    ui.children().each(function() {
      $(this).width($(this).width());
    });
    return ui;
  };

  $(".sortable tbody").sortable({
    helper: fixHelper,
    distance: 5,
    items: "tr:not(.exclude)",
    placeholder: "ui-state-highlight",
    stop: movePlaceholder,
    update: function() {
      var data = $(this).sortable('serialize');
//console.log(data);
      $.ajax({
        data: data,
        type: 'POST',
        url: base_url+"includes/ajax.php?action=sort",
        success: function(data){
console.log(data);
          if(data!='') {
            setMssg(data);
          }
        }
      });
    }
  });

  function movePlaceholder(e, ui) {
//console.log($(ui.item.context.parentElement).find("tr.prodtoggle-item_"+ui.item[0].attributes["data-id"].value).length);
//$(ui.item.context.parentElement).find("tr.prodtoggle-item_"+ui.item[0].attributes["data-id"].value).css("background","blue")
     $(ui.item.context.parentElement).find("tr.prodtoggle-item_"+ui.item[0].attributes["data-id"].value).insertAfter($(ui.item));
     $(ui.item.context.parentElement).find("tr.quote-kit-prod-"+ui.item[0].attributes["data-id"].value).insertAfter($(ui.item));

  }

  $(".sortable tbody").disableSelection();


  $(".sortable-contact tbody").sortable({
    helper: fixHelper,
    distance: 5,
    items: "tr:not(.exclude)",
    placeholder: "ui-state-highlight",
    update: function() {
      var data = $("#contact_field_form").serializeArray();
//console.log(data);
      $.ajax({
        data: data,
        type: 'POST',
        url: base_url+"includes/ajax.php?action=sort",
        success: function(data){
//console.log(data);
          if(data!='') {
            setMssg(data);
          }
        }
      });
    }
  });

  $(".sortable-contact tbody").disableSelection();

  $(".addcontactfield").click(function() {
    var $tar = $(this).parents("tr:first");
    var $str = $('<tr><td><input type="text" name="name[]" value="" class="form-control input-sm" placeholder="Field Name"></td><td><select name="type[]" class="form-control input-sm"><option value="text" selected="">text</option><option value="textarea">textarea</option><option value="date">date</option><option value="file">file</option></select></td><td></td></tr>');
    $str.insertBefore($tar);
  })

  $(".addspecdproject").click(function() {
    var $par = $(this).parents("tr:first");
    var $tar = $(this).parents("table:first").find("tr.spec-row:first").clone();
    $tar.find("input.spec-name").val('').attr("name","specdproject_name[]");
    $tar.insertBefore($par);
  })

  $(".savecontactfields").click(function() {
    var data = $("#contact_field_form").serializeArray();
    $.ajax({
      data: data,
      type: 'POST',
      url: base_url+"includes/ajax.php?action=sort",
      success: function(data){
//console.log(data);
        if(data!='') {
          setMssg(data);
          location.href = base_url+'admin-settings/';
        }
      }
    });
  })

  $(".addactiontype").click(function() {
    var $tar = $(this).parents("tr:first");
    var $str = $('<tr><td><input type="text" name="type[]" value="" class="form-control input-sm" placeholder="Type" size=30 data-id="0"></td></tr>');
    $str.insertBefore($tar);
  })
/*
  $(".addcost").click(function() {
    var $tar = $(this).parents("tr:first");
    var $str = $(`<tr><td><input type="text" name="type[]" value="" class="form-control input-sm" placeholder="Type" size=30 data-id="0"></td></tr>`);
    $str.insertBefore($tar);
  })
*/
  $(".adddoccat").click(function() {
    var $tar = $(this).parents("tr:first");
    var $str = $('<tr><td><input type="hidden" name="dc_cat_id[]" value="0"><input type="text" name="dc_cat_name[]" value="" class="form-control input-sm" placeholder="Category" size="30"></td><td><input type="text" name="dc_cat_abbrev[]" value="" class="form-control input-sm" placeholder="Abbrev" size="30"></td></tr>');
    $str.insertBefore($tar);
    $str.find("input[type=text]:first").focus();
  })

  $(".savecontactfields").click(function() {
    var data = $("#contact_field_form").serializeArray();
    $.ajax({
      data: data,
      type: 'POST',
      url: base_url+"includes/ajax.php?action=sort",
      success: function(data){
//console.log(data);
        if(data!='') {
          setMssg(data);
          location.href = base_url+'admin-settings/';
        }
      }
    });
  })

  $(".saveactiontypes").click(function() {
    var d = [];
    $("input[type=text]").each(function() {
      var element = {};
      element.id = $(this).attr("data-id");
      element.val = $(this).val();
      d.push(element);
    })

    $.ajax({
      data: {v: JSON.stringify(d)},
      type: 'POST',
      url: base_url+"includes/ajax.php?action=save&type=action-types",
      success: function(data){
//console.log(data);
        location.href = base_url+'admin-settings/?t=action-types';
        if(data!='') {
          setMssg(data);
        }
      }
    });
  })

  $(".savenotetypes").click(function() {
    var d = [];
    $("input[type=text]").each(function() {
      var element = {};
      element.id = $(this).attr("data-id");
      element.val = $(this).val();
      d.push(element);
    })

    $.ajax({
      data: {v: JSON.stringify(d)},
      type: 'POST',
      url: base_url+"includes/ajax.php?action=save&type=note-types",
      success: function(data){
//console.log(data);
        location.href = base_url+'admin-settings/?t=note-types';
        if(data!='') {
          setMssg(data);
        }
      }
    });
  })


  $(".addfield").click(function() {
    var d = $.parseJSON($("select[name=fieldtype] option:selected").attr("data-id"));
    var $t = $("<tr class='customrow'><td>"+d.name+"</td><td><input type='"+d.type+"' name='customfield[]' data-sort='"+d.sort+"' data-name='"+d.name+"' data-type='"+d.type+"' class='form-control input-sm' placeholder='"+d.name+"'></td></tr>");
    $("select[name=fieldtype] option:selected").attr("disabled","disabled");
    $("select[name=fieldtype]").prop('selectedIndex',0);

    $t.insertBefore($(this).parents("tr:first"));
    $t.find("input").focus();

    if($("select[name=fieldtype] > option").length==0) {
      $("tr.fieldtypes").remove();
    }
  })


  $(".savecontact").click(function() {
    var id = $('.addcontactfrm input[name=client_id]').val();
    var custom = '[';
    var ct = $("input[name^=customfield]").length;
    var j = 0;

    for (var i = 0; j < ct; i++) {
      if($("input[name^=customfield][data-sort="+i+"]").length>0) {
        var $this = $("input[name^=customfield][data-sort="+i+"]");
        if($this.val()!='') {
          custom = custom + '{"name":"' + $this.attr("data-name") + '","type":"' + $this.attr("data-type") + '","value":"' + $this.val() + '","sort":"'+$this.attr("data-sort")+'"},';
        }
        j++;
      }
    }
    if(custom.length>1) {
      custom = custom.substring(0,(custom.length-1)) + ']';
    } else {
      custom = custom + ']';
    }
//console.log(custom);
    $("input[name=customstring]").val(custom);
    var form = $('.addcontactfrm');
    $.ajax({
      data: form.serialize(),
      type: 'POST',
      url: base_url+"includes/ajax.php?action=save",
      success: function(data){
//console.log(data);
        if(data='') {
          setMssg(data);
        } else {
          location.href = base_url+'customers/view/'+id;
        }
      }
    });
  })


  if($(".colorpicker").length >0) {    
    var defaultColor = $(".colorpicker").attr("color");
    const pickr = new Pickr({
      el: '.colorpicker',

      default: defaultColor,
      theme: 'nano',
 defaultRepresentation: 'HEX',
      components: {

          preview: true,
          hue: true,

          interaction: {
            hex: true,
            input: true,
            clear: true,
            save: true
          }          
      },
    });

    pickr.on('save', (color, instance) => {
      var c = color.toHEXA().toString(); 
      $("input[name=wpc_hex]").val(c);
    });
  }

  function buildInp($elem) {
    if($elem.attr("data-type")=="checkbox") {
      if($elem.attr("data-orig")=='1') {
        var s = 'checked';
      } else {
        var s = '';
      }
      return "<input class='form-control roweditfield' type='checkbox' name='"+$elem.attr("data-field")+"' data-default='"+$elem.text()+"' " + s + ">";
    } else if($elem.attr("data-field") == 'wpc_hex') {
      return "<div class='colorpicker'></div><input type='hidden' name='wpc_hex' value='"+$elem.text().replace("%","")+"'>";
      pickr.init();
    } else {
      return "<input class='form-control roweditfield input-sm' type='text' name='"+$elem.attr("data-field")+"' value='"+$elem.text().replace("%","")+"' data-default='"+$elem.text()+"'>";
    }
  }

  $(".wp-cancel").on("click",function() {
    var $tr = $(this).parents("tr:first");

    $(".roweditfield").each(function() {
      $(this).parents("td:first").html($(this).attr("data-default"));
    })
    $("input[name=id]").val("0");
    $(".addrow").show();
    $(".addrow input").removeAttr("disabled");
    $tr.find("img").show();
    $tr.find("input[type=button]").hide();

  })

  $(".wp-save").on("click",function() {
    var $this=$(this);
    var $tr = $this.parents("tr:first");
    var form = $('#wpform');
    var fd = new FormData(document.getElementById("wpform"));

    $("input[name=id]").val($(this).parents("tr:first").attr("data-id"));

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=wallprotex",
      data: fd,
      type:'post',
      cache: false,
      contentType: false,
      processData: false,
      success: function(data){
        if(data!='') {
          location.href=base_url+'wallprotex/components/?t='+data;
        }
        $(".roweditfield").each(function() {
          $(this).parents("td:first").html($(this).val());
        })
        $("input[name=id]").val("0");
        $(".addrow").show();
        $(".addrow input").removeAttr("disabled");
        $tr.find("img").show();
        $tr.find("input[type=button]").hide();
      }
    });


  })

  $(".wpfield").keydown(function(e) {
    var code = e.keyCode || e.which;
    if(code==13) {
      e.preventDefault();
      $(".wp-insert").click();
    }
  })

  $(".addproduct").click(function() {
    var errors = 0;
    $(".req").each(function() {
      if($(this).val()=='') {
        $(this).addClass('error');
      }
    })

    if($(".error").length>0) {
      setMssg('Please complete all required fields');
      $(".error:first").focus();
      return false;
    } else {
      $("#addproductfrm").submit();
    }

  })

  $(".addtime").click(function(e) {
    e.preventDefault();
    var $t = $(".time-table:last").clone();
    var v = $(".time-table:last").find("select[name^='lsched_timeout_time']").val();

    $t.find("select[name^=lsched_timein_time]").val(v);
    $t.find("textarea").val('');
    $t.insertAfter($(".time-table:last"));
  })

  $(".wp-insert").click(function() {
    var $this=$(this);
    var form = $('#wpform');
    var fd = new FormData(document.getElementById("wpform"));

    $(".req").each(function() {
      if($(this).val()=='') {
        $(this).addClass('error');
      }
    })
    if($(".error").length>0) {
      setMssg('Please complete all required fields');
      $(".error:first").focus();
      return false;
    }
//console.log(form);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=wallprotex",
      data: fd,
      type:'post',
      cache: false,
      contentType: false,
      processData: false,
      success: function(data){

        if(data!='') {
          if(data=='productlines') {
            location.href=base_url+'wallprotex/products/';
          } else if(data=='kits') {
            location.href=base_url+'wallprotex/kits/';
          } else {
            location.href=base_url+'wallprotex/components/?t='+data;
          }
        }

      }
    });
  })

  $(".rowedit").click(function() {
    $(".addrow").hide();
    $(".addrow input").attr("disabled","disabled");

    var $tr = $(this).parents("tr:first");
    $("input[name=id]").val($tr.attr("data-id"));
    $tr.find(".inp-switch").each(function() {
      var inp = buildInp($(this));
      $(this).html(inp);
    })
    $(".roweditfield:first").select();
    $tr.find("img").hide();
    $tr.find(".btn").show();
  })


  $(".roweditprodlines").click(function() {
    window.location.href="view/"+$(this).parents("tr:first").attr("data-id");
  })

  $(".roweditkits").click(function() {
    window.location.href="view/"+$(this).parents("tr:first").attr("data-id");
  })

  $(".detail-upd").click(function() {
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=wp-series-"+$(this).parents("ul:first").attr("data-detail")+"&id="+$(this).parents("ul:first").attr("data-id"),
      data: $(".detail-upd").serialize(),
      dataType: "html",
      type:'post',
      success: function(data){
        if(data=="Color" || data=="Width" || data=="Length" || data=="Hardware") {
          setMssg(data+" assignment saved.");
        } else {
console.log(data);
        }
      }
    });
  })

  $("input[name=wppl_markup]").blur(function() {
    var mark='';
    mark = (1+$("input[name=wppl_markup]").val()/100) * $("input[name=wppl_cost]").val();
    $(".markup-disp").text(mark.toFixed(2));

    var discount='';
    discount = (1+$("input[name=wppl_markup]").val()/100) * $("input[name=wppl_cost]").val() - (1+$("input[name=wppl_markup]").val()/100) * $("input[name=wppl_cost]").val()*$("input[name=wppl_maxdiscount]").val()/100;
    $(".discount-disp").text(discount.toFixed(2));
  })

  $("input[name=wppl_maxdiscount]").blur(function() {
    var discount='';
    discount = (1+$("input[name=wppl_markup]").val()/100) * $("input[name=wppl_cost]").val() - (1+$("input[name=wppl_markup]").val()/100) * $("input[name=wppl_cost]").val()*$("input[name=wppl_maxdiscount]").val()/100;
    $(".discount-disp").text(discount.toFixed(2));

    var mark='';
    mark = (1+$("input[name=wppl_markup]").val()/100) * $("input[name=wppl_cost]").val();
    $(".markup-disp").text(mark.toFixed(2));
  })


  $("input[name=wpk_markup]").blur(function() {
    var mark='';
    mark = (1+$("input[name=wpk_markup]").val()/100) * $(".kitcost").text();
    $(".markup-disp").text(mark.toFixed(2));

    var discount='';
    discount = (1+$("input[name=wpk_markup]").val()/100) * $(".kitcost").text() - (1+$("input[name=wpk_markup]").val()/100) * $(".kitcost").text()*$("input[name=wpk_maxdiscount]").val()/100;
    $(".discount-disp").text(discount.toFixed(2));
  })

  $("input[name=wpk_maxdiscount]").blur(function() {
    var discount='';
    discount = (1+$("input[name=wpk_markup]").val()/100) * $(".kitcost").text() - (1+$("input[name=wpk_markup]").val()/100) * $(".kitcost").text()*$("input[name=wpk_maxdiscount]").val()/100;
    $(".discount-disp").text(discount.toFixed(2));

    var mark='';
    mark = (1+$("input[name=wpk_markup]").val()/100) * $(".kitcost").text();
    $(".markup-disp").text(mark.toFixed(2));
  })

  $(".wpquotetoggle").click(function() {
    if($(this).val()=='prod') {
      $(".prod-list").show();
      $(".kit-list").hide();
      $(".custom-item").hide();
    } else if($(this).val()=='kits') {
      $(".prod-list").hide();
      $(".kit-list").show();
      $(".custom-item").hide();
    } else {
      $(".prod-list").hide();
      $(".kit-list").hide();
      $(".custom-item").show();
    }
  })

  $(".prod-list-item select[name=wppl_id]").on("change", function() {
    $("input[name=wpqi_quantity]").focus();
  });

  $(".prod-list select[name=wp_id]").change(function() {
    var v = $(this).val();
    if($(this).val()>0) {
      $.ajax({
        url: base_url+"includes/ajax.php?action=get&type=productsbyseries",
        data: {wp_id : v},
        type:'post',
        success: function(data){
          $(".prod-item-list").html(data);
        }
      });
    }
  })

  $(".kit-list select[name=wp_id]").change(function() {
    var v = $(this).val();
    if($(this).val()>0) {
      $.ajax({
        url: base_url+"includes/ajax.php?action=get&type=kitsbyseries",
        data: {wp_id : v},
        type:'post',
        success: function(data){
          $(".kit-item-list").html(data);
          $("#prods_auto").attr("wp_id",v).focus();
        }
      });
    }
  })

  $(".add-quote-item").click(function() {
    var $form = $("#wp-items-form");
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=wp-quote-item",
      data: $form.serialize(),
      type:'post',
      success: function(data){
//console.log($form.serialize());
//console.log(data);
        if(data==1) {
          window.location.reload();
        }
      }
    });
  })

  $(".color-row").on("click", ".wpqi_premium", function() {
    var id = $(this).attr("data-id");
    if($(this).is(":checked")) {
      var v = 1;
    } else {
      var v = 0;
    }
//console.log(id,v);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=colorpremium",
      data: {id : id, val: v},
      type:'post',
      success: function(data){
//console.log(data);
      }
    });
  })

  $(".premiumcharge").change(function() {
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=colorpremiumcharge",
      data: {val: $this.val()},
      type:'post',
      success: function(data){
//console.log(data);
      }
    });
  })


  $(".color-row").on("change",".wpqi_premium", function() {
    if($(this).parents("table:first").hasClass("prod-only")) {
      var $trprev = $(this).parents("tr.prodtoggle-item:first").prev("tr");
      var $tr = $(this).parents("tr.prodtoggle-item:first");
      var $trtop = $(this).parents("tr.prodtoggle-item:first").prev("tr");

      if($(this).is(":checked")) {
        var upcharge = $(this).parents("table:first").attr("data-upcharge");

        $tr.find(".re_upcharge").text(($trprev.find(".markup").parent("td").attr("data-orig")*upcharge/100).toFixed(3));
        $tr.find(".de_upcharge").text(($trprev.find(".unitcost").parent("td").attr("data-orig")*upcharge/100).toFixed(3));
        $tr.find(".rt_upcharge").text(($trprev.find(".topretailitem").parent("td").attr("data-orig")*upcharge/100).toFixed(2));
        $tr.find(".dt_upcharge").text(($trprev.find(".topsub").parent("td").attr("data-orig")*upcharge/100).toFixed(2));

      } else {
        $tr.find(".re_upcharge").text("");
        $tr.find(".de_upcharge").text("");
        $tr.find(".rt_upcharge").text("");
        $tr.find(".dt_upcharge").text("");
      }

    } else {
      var $trprev = $(this).parents("tr.quote-kit-prod:first").prev("tr");
      var $tr = $(this).parents("tr.quote-kit-prod:first");
      var $trtop = $(this).parents("table").find("tr.topkit[data-id="+$trprev.attr("parent-id")+"]");

      if($(this).is(":checked")) {
        var upcharge = $(this).parents("table:first").attr("data-upcharge");

        $tr.find(".re_upcharge").text(($trprev.find(".markup").parent("td").attr("data-orig")*upcharge/100).toFixed(3));
        $tr.find(".de_upcharge").text(($trprev.find(".unitcost").parent("td").attr("data-orig")*upcharge/100).toFixed(3));
        $tr.find(".rt_upcharge").text(($trprev.find(".retailitem").parent("td").attr("data-orig")*upcharge/100).toFixed(2));
        $tr.find(".dt_upcharge").text(($trprev.find(".sub").parent("td").attr("data-orig")*upcharge/100).toFixed(2));

        var kitretaileach = parseFloat($trtop.find(".kitretaileach").text().replace(",",""))+parseFloat($tr.find(".re_upcharge").text().replace(",",""))
        var kitdiscounteach = parseFloat($trtop.find(".kitdiscounteach").text().replace(",",""))+parseFloat($tr.find(".de_upcharge").text().replace(",",""))
        var retailitem = parseFloat($trtop.find(".topretailitem").text().replace(",",""))+parseFloat($tr.find(".rt_upcharge").text().replace(",",""))
        var sub = parseFloat($trtop.find(".topsub").text().replace(",",""))+parseFloat($tr.find(".dt_upcharge").text().replace(",",""))

        $trtop.find(".kitretaileach").text(kitretaileach.toFixed(3));
        $trtop.find(".kitdiscounteach").text(kitdiscounteach.toFixed(3));
        $trtop.find(".topretailitem").text(retailitem.toFixed(2));
        $trtop.find(".topsub").text(sub.toFixed(2));
      } else {
        var kitretaileach = parseFloat($trtop.find(".kitretaileach").text().replace(",",""))-parseFloat($tr.find(".re_upcharge").text().replace(",",""))
        var kitdiscounteach = parseFloat($trtop.find(".kitdiscounteach").text().replace(",",""))-parseFloat($tr.find(".de_upcharge").text().replace(",",""))
        var retailitem = parseFloat($trtop.find(".topretailitem").text().replace(",",""))-parseFloat($tr.find(".rt_upcharge").text().replace(",",""))
        var sub = parseFloat($trtop.find(".topsub").text().replace(",",""))-parseFloat($tr.find(".dt_upcharge").text().replace(",",""))

        $trtop.find(".kitretaileach").text(kitretaileach.toFixed(3));
        $trtop.find(".kitdiscounteach").text(kitdiscounteach.toFixed(3));
        $trtop.find(".topretailitem").text(retailitem.toFixed(2));
        $trtop.find(".topsub").text(sub.toFixed(2));

        $tr.find(".re_upcharge").text("");
        $tr.find(".de_upcharge").text("");
        $tr.find(".rt_upcharge").text("");
        $tr.find(".dt_upcharge").text("");
      }

    }


    var retailtotal = 0;
    $(".topretailitem").each(function() {
      if($(this).text().replace(",","")=='') {
        var v = 0;
      } else {
        var v = parseFloat($(this).text().replace(",",""));
      }
      retailtotal = retailtotal + v;
    })

    $(".retailitemtotal").text(retailtotal.toFixed(2));
    $(".retailtotal").text(retailtotal.toFixed(2));

    var newitemtot=0;
    $(".topsub").each(function() {
      if($(this).text().replace(",","")=='') {
        var v = 0;
      } else {
        var v = parseFloat($(this).text().replace(",",""));
      }
      newitemtot = parseFloat(newitemtot) + v;
//console.log(newitemtot,v);
    })

    var d = parseFloat(newitemtot-(newitemtot*$("input[name=wpq_discount]").val()/100));
    var t = parseFloat($("input[name=wpq_taxed]").val());
    var s = parseFloat($("input[name=wpq_shipping]").val());

    $(".itemtotal").text((newitemtot).toFixed(2));
    $(".grandtotal").text((t+s+d).toFixed(2));

    var basecosttotal = 0;
    $(".quotehighlight").not(".dontinclude").each(function() {
      basecosttotal = basecosttotal + parseFloat($(this).attr("data-totalcost"));
    })

    $(".basesubtotal").text(basecosttotal.toFixed(2));
    $(".margin").text((newitemtot-basecosttotal).toFixed(2));
    $(".marginpercent").text(((newitemtot-basecosttotal)/parseFloat($(".grandtotal").text().replace(",",""))*100).toFixed(2));

  })


  $(".quoteitemnotes").blur(function() {
    var val = $(this).val();
    var id = $(this).parents("tr:first").attr("data-id");

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=quoteitemnotes",
      data: {id : id, val: val},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Notes have been saved.");
        }
//console.log(data);
      }
    });
  });

  $(".productselect").change(function() {
    var $this = $(this);
//    if($(".productselect option:selected").attr("data-type")=="foot") {
      $(".prod-length").hide();

      $.ajax({
        url: base_url+"includes/ajax.php?action=get&type=lengthsbyproduct",
        data: {id : $(".productselect").val()},
        type:'post',
        success: function(data){
          if(data==1) {
  //          setMssg("Notes have been saved.");
          }
            $(".wpka_length").html(data).show();
//  console.log(data);
        }
      });

/*
    } else {
      $(".prod-length").hide();
    }
*/
  })

  $(".listoptions").change(function() {
    var $this = $(this);
    if($(this).parents("tr.kitproducts:first").length>0) {
      var id = $(this).parents("tr.kitproducts:first").attr("data-id");
    } else {
      var id = $(this).parents("tr:first").attr("data-id");
    }
    var type = $(this).attr("data-type");

    if(type=="coloroption") {
      if($('option:selected', this).attr('data-premium')=='yes') {
        $this.parent().find(".upchargecheck").remove();
        $("<label class='upchargecheck'>&nbsp;<input type='checkbox' class='wpqi_premium' name='wpqi_premium' data-id='"+id+"'> Charge for Premium</label>").insertAfter($this);
      } else {
        if($(".upchargecheck").length>0 && $(".wpqi_premium").is(":checked")) {
          $(".wpqi_premium").click();
        }
        $this.parent().find(".upchargecheck").remove();
      }
    }

    if(type=="lengthoption" && $(this).parents("tr.kitproducts").length==0) {
      var $tr = $(this).parents("tr.prodtoggle-item").prev("tr");
      var mult = $('option:selected', this).attr('data-inches')/12;

      var retail = $tr.attr("data-retail");
      var min = parseFloat($tr.attr("data-min"));
      var unit = parseFloat($tr.attr("data-unit"));

      $tr.find(".markup").text((retail*mult).toFixed(2));
      $tr.find(".minprice").text((min*mult).toFixed(2));
      $tr.find(".unitcost").text((unit*mult).toFixed(2));

      var curr = parseFloat($tr.find(".sub").text());
      var qty = parseFloat($tr.find(".qty").text());
      var unitcost = parseFloat($tr.find(".unitcost").text());
      var topretailitem = (retail*mult*qty).toFixed(2);
      var topsub = (unit*mult*qty).toFixed(2);

      if($tr.attr("data-unittype")=="Foot") {
        topretailitem = topretailitem/mult;
        topsub = topsub/mult;
      }

      $tr.find(".topretailitem").text(parseFloat(topretailitem).toFixed(2));
      $tr.find(".topsub").text(parseFloat(topsub).toFixed(2));

      var retailtotal = 0;
      $(".topretailitem").each(function() {
        var n = parseFloat($(this).text().replace(",",""));
        if(n=='' || Number.isNaN(n)) {
          n = 0;
        }
        retailtotal = retailtotal + n;
//console.log(retailtotal, n);
      })

      $(".retailitemtotal").text(retailtotal.toFixed(2));
      $(".retailtotal").text(retailtotal.toFixed(2));

      $tr.find(".sub").text((qty * $tr.find(".unitcost").text()).toFixed(2));

      var newitemtot=0;
      $(".topsub").each(function() {
        if($(this).text().replace(",","")=='') {
          var v = 0;
        } else {
          var v = parseFloat($(this).text().replace(",",""));
        }
        newitemtot = parseFloat(newitemtot) + v;
//console.log(newitemtot,v);
      })


      var d = parseFloat(newitemtot-(newitemtot*$("input[name=wpq_discount]").val()/100));
      var t = parseFloat($("input[name=wpq_taxed]").val());
      var s = parseFloat($("input[name=wpq_shipping]").val());

      $(".itemtotal").text((newitemtot).toFixed(2));
      $(".grandtotal").text((t+s+d).toFixed(2));

      var basecost = mult*qty*$tr.attr("data-unitcost");

      $tr.attr("data-totalcost",basecost);

      var basecosttotal = 0;
      $(".quotehighlight").not(".dontinclude").each(function() {
        basecosttotal = basecosttotal + parseFloat($(this).attr("data-totalcost"));
      })

      $(".basesubtotal").text(basecosttotal.toFixed(2));
      $(".margin").text((newitemtot-basecosttotal).toFixed(2));
      $(".marginpercent").text(((newitemtot-basecosttotal)/parseFloat($(".grandtotal").text().replace(",",""))*100).toFixed(2));
    }

    var val = $(this).val();
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type="+type,
      data: {id : id, val: val},
      type:'post',
      success: function(data){
//console.log(data);
      }
    });
  })

  $(".quote-kit").click(function() {
    if($("tr.quote-kit-prod-"+$(this).attr("data-id")).css("display")=="none") {
      $("tr.quote-kit-prod-"+$(this).attr("data-id")).show();
    } else {
      $("tr.quote-kit-prod-"+$(this).attr("data-id")).hide();
    }
  })

  $(".prodtoggle").click(function() {
    if($("tr.prodtoggle-item_"+$(this).attr("data-id")).css("display")=="none") {
      $("tr.prodtoggle-item_"+$(this).attr("data-id")).show();
    } else {
      $("tr.prodtoggle-item_"+$(this).attr("data-id")).hide();
    }
  })

  $(".filter select[name=wp_id]").change(function() {
    var $this = $(this);
    if($this.val()==0) {
      $(".prodkitlist tr").show();
      return false;  
    }
    $(".prodkitlist tr").not(".exclude").each(function() {
      if($(this).attr("series-id")!=$this.val()) {
        $(this).hide();
      } else {
        $(this).show();
      }
    })
  })

  $(".quote-charges").change(function() {
    var val = $(this).val();
    var field = $(this).attr("name");
//console.log(field);
    var id = $(this).parents("table:first").attr("data-id");
    if(field=="wpq_taxed") {
      var ttle = "Tax";
    } else if (field=="wpq_shipping" || field=="wpq_freight" || field=="wpq_additionalshipping" || field=="wpq_additionalshippingtype" || field=="wpq_handling_ah" || field=="wpq_handling_lp" || field=="wpq_handling_lp_res") {
      var ttle = "Shipping";
    } else {
      var ttle = "Discount";      

      if($(this).val() > parseFloat($(this).attr("max"))) {
        $(this).val($(this).attr("max"));
        val = $(this).attr("max");
      } else {
        val = $(this).val();
      }
    }

    if(val=='') {
      val = 0;
    }

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=quotecharge",
      data: {id : id, val: val, field: field},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg(ttle+" has been saved.");

          var d = parseFloat(parseFloat($(".itemtotal").text().replace(/,/g, ''))-(parseFloat($(".itemtotal").text().replace(/,/g, ''))*$("input[name=wpq_discount]").val()/100));
          var t = parseFloat($("input[name=wpq_taxed]").val().replace(/,/g, ''));
          var s = parseFloat($("input[name=wpq_shipping]").val().replace(/,/g, ''));
          var as = parseFloat($("input[name=wpq_additionalshipping]").val().replace(/,/g, ''));
          var l = parseFloat($("input[name=wpq_labor]").val().replace(/,/g, ''));
//console.log(d,t,s,as,l);
          $(".grandtotal").text((t+s+as+d+l).toFixed(2));
          $(".margin").text((d-parseFloat($(".basesubtotal").text().replace(/,/g, ''))).toFixed(2));
          $(".marginpercent").text(((d-parseFloat($(".basesubtotal").text().replace(/,/g, '')))/(parseFloat($(".grandtotal").text().replace(/,/g, ''))-l)*100).toFixed(2));
        } else {
console.log(data);
        }
      }
    });

  })

  $("input[name=wpka_display],.kit-assign").change(function() {
    var v = 0;
    var $tr = $(this).parents("tr:first");
    var id = $tr.attr("data-id");
    if($(this).is(":checked")) {
      v = 1;
    }
    var q = $tr.find("input[name=wpka_quantity]").val();
    if($tr.find("select[name=wpl_id]").val()==undefined) {
      var l = 0;
    } else {
      var l = $tr.find("select[name=wpl_id]").val();
    }

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=kititemdisplay",
      data: {id : id, val: v, qty: q, len: l},
      type:'post',
      success: function(data){
console.log(data);
        if(data==1) {
          setMssg("Display setting has been saved.");
        }
      }
    });
  })



  $(".quote-display").change(function() {
    var id = $(this).parents("table:first").attr("data-id");
    var i=0,de=0,re=0,dt=0,rt=0,ad=0,l=0,la=0,cm=0,dm=0,ex=0,exp=0;
    if($("input[name=wpq_itemize]").is(":checked")) {
      i = 1;
    }
    if($("input[name=wpq_retaileach]").is(":checked")) {
      re = 1;
    }
    if($("input[name=wpq_discounteach]").is(":checked")) {
      de = 1;
    }
    if($("input[name=wpq_retailtotal]").is(":checked")) {
      rt = 1;
    }
    if($("input[name=wpq_discounttotal]").is(":checked")) {
      dt = 1;
    }
    if($("input[name=wpq_additionaldiscount]").is(":checked")) {
      ad = 1;
    }
    if($("input[name=wpq_showlabor]").is(":checked")) {
      l = 1;
    }
    if($("input[name=wpq_showlaboramount]").is(":checked")) {
      la = 1;
    }
    if($("input[name=wpq_chargeminimum]").is(":checked")) {
      cm = 1;
    }
    if($("input[name=wpq_displayminimum]").is(":checked")) {
      dm = 1;
    }
    if($("input[name=wpq_expandedforms]").is(":checked")) {
      ex = 1;
    }
    if($("input[name=wpq_expandedformsproducts]").is(":checked")) {
      exp = 1;
    }

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=quoteitemdisplay",
      data: {id : id, itemize: i, retaileach: re, discounteach: de, retailtotal: rt, discounttotal: dt, additionaldiscount: ad, labor: l, laboramount: la, chargeminimum: cm, displayminimum: dm, expandedform: ex, expandedformproducts: exp},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Display setting has been saved.");
        }
      }
    });

  })

  $(".invoice-display").change(function() {
    var id = $(this).parents("table:first").attr("data-id");
    var pr=0,ad=0,sh=0;
    if($("input[name=wpp_displayprices]").is(":checked")) {
      pr = 1;
    }
    if($("input[name=wpp_additionaldiscount]").is(":checked")) {
      ad = 1;
    }
    if($("input[name=wpp_displayshipping]").is(":checked")) {
      sh = 1;
    }
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=invoicedisplay",
      data: {id : id, prices: pr, additionaldiscount: ad, shipping: sh},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Display setting has been saved.");
        } else {
          console.log(data);
        }
      }
    });
  })


  $(".cust-page").click(function() {
    $(".cust-page").removeClass("selected");
    $(this).addClass("selected");
    $(".togglepages").hide();
    $("."+$(this).attr("data-type")).show();
  })



  $(".paletteheader").on("click", ".select-palette", function() {
    var $this = $(this);
    $(this).removeClass("select-palette");
    $(this).addClass("unselect-palette");
    $(this).text("(unlink palette)");

    $("input[data-palette="+$(this).attr("data-name")+"]").each(function() {
      if(!$(this).is(":checked")) {
        $(this).prop("checked",true);
      }
    })

    var colors = '';
    $("input[name^=wpd_colors]:checked").each(function() {
      colors = colors + $(this).val()+',';
    })

    var val = '';
    $(".unselect-palette").each(function() {
      val = val + $(this).attr("data-name")+",";
    })
//console.log(val);

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=selectpalette",
      data: {id : $this.attr("data-id"), val: val, colors: colors},
      type:'post',
      success: function(data){
//console.log(data);
        if(data==1) {
          setMssg("Pallete has been saved.");
        }
      }
    });
  })

  $(".paletteheader").on("click", ".unselect-palette", function() {
    var $this = $(this);
    $(this).removeClass("unselect-palette");
    $(this).addClass("select-palette");
    $(this).text("(link palette)");

    $("input[data-palette="+$(this).attr("data-name")+"]").each(function() {
      if($(this).is(":checked")) {
        $(this).prop("checked",false);
      }
    })

    var colors = '';
    $("input[name^=wpd_colors]:checked").each(function() {
      colors = colors + $(this).val()+',';
    })

    var val = '';
    $(".unselect-palette").each(function() {
      val = val + $(this).attr("data-name")+",";
    })

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=selectpalette",
      data: {id : $this.attr("data-id"), val: val, colors: colors},
      type:'post',
      success: function(data){
//console.log(data);
        if(data==1) {
          setMssg("Pallete has been saved.");
        }
      }
    });
  })

  $(".copycustomer").click(function() {
    if($(this).is(":checked")) {
      $("."+$(this).attr("name")+"field").each(function() {
        $(this).val($(this).attr("data-client"));
      })
    } else {
      $("."+$(this).attr("name")+"field").each(function() {
        $(this).val("");
      })
    }
  })

  $(".copyshipping").click(function() {
    if($(this).is(":checked")) {
      $(".billingcheckfield").each(function() {
        $(this).val($("input[name="+$(this).attr("name").replace("billing","shipping")+"]").val());
      })
    } else {
      $(".billingcheckfield").each(function() {
        $(this).val("");
      })
    }
  })

  $(".verifiedcheck").click(function() {
    var $this = $(this);
    if($(this).is(":checked")) {
      var d = 'NOW()';
    } else {
      var d = 'NULL';
    }    
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=verify",
      data: {id : $this.attr("data-id"), val: d},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Verification has been saved.");
        }
      }
    });
  })

  $(".po_wo").blur(function() {
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=po_wo",
      data: {id : $this.attr("data-id"), val: $this.val()},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("WO/PO Number has been saved.");
        }
      }
    });
  })

  $(".okcheck").click(function() {
    var $this = $(this);
    if($(this).is(":checked")) {
      var d = 'NOW()';
    } else {
      var d = 'NULL';
    }    
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=ok",
      data: {id : $this.attr("data-id"), val: d},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("OK to Order has been saved.");
        }
      }
    });
  })

  $(".deliverydate").change(function() {
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=estdelivery",
      data: {id : $this.attr("data-id"), val: $this.val()},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Date has been saved.");
        } else {
//console.log(data);
        }
      }
    });
  })

  $(".shipdate").change(function() {
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=shipdate",
      data: {id : $this.attr("data-id"), val: $this.val()},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Date has been saved.");
        } else {
//console.log(data);
        }
      }
    });
  })

  $(".pickedcheck").click(function() {
    var $this = $(this);
    if($(this).is(":checked")) {
      var d = 'NOW()';
    } else {
      var d = 'NULL';
    }    
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=picked",
      data: {id : $this.attr("data-id"), val: d},
      type:'post',
      success: function(data){
        if(data==1) {
          setMssg("Picked has been saved.");
        }
      }
    });
  })

  $(".lengthonquote,.hwonquote,.coloronquote").click(function() {
    var $this = $(this);
    var t = $(this).attr("name");
    var v = 0;
    if($(this).is(":checked")) {
      v = 1;
    }

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=showonquote",
      data: {id : $this.attr("data-id"), val: v, field: t},
      type:'post',
      success: function(data){
//console.log(data);
        if(data==1) {
          setMssg("Display has been saved.");
        }
      }
    });
  })



  if($(".forceopen").length>0) {
    $(".forceopen").each(function() {
      $(this).parents("tr").addClass("forceopen");
    })
  }

  $(".markcomplete").click(function() {
    var data = JSON.parse($(this).parents(".actionitem").attr("data"));
//console.log(data);
    var ar = ["la_id","action_title","assigned_by","la_response"];
    $("#completeactions").find("input[name=la_id]").val(data.la_id);
    $("#completeactions").find("input[name=action_id]").val(data.action_id);
    for (var i = 0; i < ar.length; i++) {
      $("#completeactions").find("."+ar[i]).html(eval("data."+ar[i]));
    }
    $("#completeactions").modal();
    $("#completeactions").find("textarea").focus();
  })

  $(".calholder").on("click", ".markcompletecal", function() {
    var data = JSON.parse($(this).attr("data"));

    var ar = ["la_id","action_title","assigned_by","la_response"];
    $("#actions").find("input[name=la_id]").val(data.la_id);
    for (var i = 0; i < ar.length; i++) {
      $("#actions").find("."+ar[i]).html(eval("data."+ar[i]));
    }
    if(data.leads_title!=null) {
      $("#actions").find(".leads_title").html('<a href="'+base_url+'wallprotex/leads/view/'+data.leads_id+'" target="_blank">'+data.leads_title+'</a>');
    } else {
      $("#actions").find(".leads_title").html('');
    }
    $("#actions").modal();
    $("#actions").find("textarea").focus();
  })


  $(".editaction").click(function() {
    var data = JSON.parse($(this).parents(".actionrow").attr("data"));

    var ar = ["la_id","action_title","assigned_by","la_note","la_response","la_actiondate"];
    $("#editactions").find("input[name=la_id]").val(data.la_id);
    for (var i = 0; i < ar.length; i++) {
      $("#editactions").find("."+ar[i]).html(eval("data."+ar[i]));
    }

    var t = eval("data.la_actiondate").split(/[- :]/);
    var d = t[1]+"/"+t[2]+"/"+t[0];

    $("#editactions").find("select[name=user_id]").val(eval("data.la_user_id"));
    $("#editactions").find("select[name=action_id]").val(eval("data.la_action_id"));
    $("#editactions").find("input[name=actiondate]").datepicker('setDate', d);

    $("#editactions").modal();
    $("#editactions").find("textarea").focus();
  })


  $('#actions,#addactions').on('shown.bs.modal', function(e) {
    if($(e.relatedTarget).data("type")!='' && typeof $(e.relatedTarget).data("type") !== "undefined") {
      $(this).find("select[name=action_id]").val($(e.relatedTarget).data("type"));
      $(this).find("select[name=user_id]").val($(e.relatedTarget).data("user"));
      $(this).find("input[name=markcomplete]").prop('checked',true);
      $(this).find("textarea[name=notes]").focus();
    } else {
      $(this).find("select[name=action_id]").focus();
    }
  });


  $(".editnote").click(function() {
    var data = JSON.parse($(this).parents(".actionrow").attr("data"));

    var ar = ["note_id","note_title","note_content"];

    $("#notes").find("input[name=note_id]").val(data.note_id);
    $("#notes").find("input[name=note_title]").val(data.note_title);
    $("#notes").find("textarea[name=note_content]").val(data.note_content);


    $("#notes").modal();
    $("#notes").find("input[type=text]:first").not(".datepicker").focus();
  })


  $(".lead_cust_edit").click(function() {
    var data = JSON.parse($(this).parents(".custitem").attr("data"));
    var ar = ["client_id","client_customername","client_addressline1","client_addressline2","client_city","client_state","client_zipcode","client_telephoneno"];
    $("#addGC").find("input[name=type]").val($(this).parents(".custitem").attr("data-type"));
    
    for (var i = 0; i < ar.length; i++) {
      $("#addGC").find("input[name="+ar[i]+"]").val(eval("data."+ar[i]));
    }
    $("#addGC").modal();
  })

  $(".lead_edit").click(function() {
    var data = JSON.parse($(this).parents(".bidding_contractor").attr("data"));
    var ar = ["client_id","client_customername","client_addressline1","client_addressline2","client_city","client_state","client_zipcode","client_telephoneno"];
    $("#addGC").find("input[name=type]").val("gc");

    for (var i = 0; i < ar.length; i++) {
      $("#addGC").find("input[name="+ar[i]+"]").val(eval("data."+ar[i]));
    }
    $("#addGC").modal();
  });

  $('#addGC').on('hidden.bs.modal', function (e) {
    $(this).find("input[type=text]").each(function() {
      $(this).val('');
    })
    
    $("#addGC").find("input[name=client_id]").val(0);
  })


  $('#notes').on('hidden.bs.modal', function (e) {
    $(this).find("textarea").val('');
    $(this).find("select").each(function() {
      $(this).prop('selectedIndex',0);
    })
    $(this).find("input[name=notetype],input[name=id],input[name=client_id]").val('');
    $(this).find("input[name=note_id]").val('0');

    $(this).find("input[type=text]").val('');
    $(this).find(".quotesrow").hide();
  })

  

  $('#editactions').on('hidden.bs.modal', function (e) {
    $(this).find("textarea").val('');
    $(this).find("select").each(function() {
      $(this).prop('selectedIndex',0);
    })
    $(this).find("type[type=hidden]").val('');
    
  })


  $(".add-note").click(function() {
    if($(this).attr("data-type")=="gc") {
      var data = JSON.parse($(this).parents(".bidding_contractor").attr("data"));
      $("#notes").find("input[name=notetype]").val('gc');
      $("#notes").find("input[name=id]").val(data.lc_id);
      $("#notes").find("input[name=client_id]").val(data.lc_client_id);
      $("#notes").find(".gctype").val('general');

      if($(this).attr("data-notetype")!='' && $(this).attr("data-notetype")!=undefined) {
        $("#notes").find("select[name=lnt_id]").val($(this).attr("data-notetype"));
        if($(this).attr("data-notetype")=='quoted') {
          $(".quotesrow").show();
          getQuotes($(".quotesrow").find("select"),"gc",data.lc_client_id);
        }
        $("#notes #notesbox").focus();
      }
      //$("#notes").find(".gctype").show();
      //$("#notes").find(".leadstype").hide();
    } else {
      $("#notes").find("input[name=notetype]").val('leads');
      //$("#notes").find(".gctype").hide();
      //$("#notes").find(".leadstype").show();
    }
    $("#notes").modal();
  })


  $("#notes").find(".notetype").change(function() {
    if($(this).val()=='quoted') {
      $(".quotesrow").show();
      if($("#notes").find("input[name=notetype]").val()=='gc') {
        getQuotes($(".quotesrow").find("select"),"gc",$("#notes").find("input[name=client_id]").val());
      } else {
        getQuotes($(".quotesrow").find("select"),"leads",'');
      }
    } else {
      $(".quotesrow").hide();
    }
  })

  function getQuotes($elem,type,id) {
    $.ajax({
      url: base_url+"includes/ajax.php?action=get&type=quotesbytype",
      data: {leadstype : type, id: id},
      type:'post',
      success: function(data){
        $elem.parents(".quotesrow").show();
        $elem.html(data);
      }
    });
  }

  $(".lead_delete").click(function() {
    $("#confirm").find("input[name=action]").val("delete");
    $("#confirm").find("input[name=source]").val("wp_leads_contractors");
    $("#confirm").find("input[name=lc_id]").val($(this).attr("data-item-id"));
    $("#confirm").modal();
  });

  $(".lead_cust_delete").click(function() {
    $("#confirm").find("input[name=action]").val("delete");
    $("#confirm").find("input[name=source]").val($(this).parents(".custitem").attr("data-type"));
    $("#confirm").modal();
  });

  $(".gridicon").click(function() {
    $(".bidding").css("width","auto");
  })

  $(".listicon").click(function() {
    var w = 305 * $(".bidding_contractor").length;
    $(".bidding").css("width",w+"px");
  })
  $(".readmore").click(function() {
    if($(this).prev(".hiddenstr").css("display")=="none") {
      $(this).prev(".hiddenstr").show();
      $(this).html(" [Hide]");
    } else {
      $(this).prev(".hiddenstr").hide();
      $(this).html(" [Read More]");
    }
  })
  $(".showaddress").click(function() {
    if($(this).prev(".address").css("display")=='none') {
      $(this).prev(".address").show();
      $(this).html("Hide Address &#9650;")
    } else {
      $(this).prev(".address").hide();
      $(this).html("Show Address &#9660;")
    }
  })


  $(".leads-filter-btn").click(function(e) {
    setCookie("leads-stage", $("select[name=stage]").val(), 90);
    setCookie("leads-user", $("select[name=user]").val(), 90);
    $(this).parents("form:first").submit();
  })

  $(".seriesfilter").change(function() {
    if($(this).val()=="" || $(this).val()==0) {
      $("tr.itemlist").removeClass("hidden").show();
      var currentUrl = window.location.href;

      var pos = currentUrl.indexOf("?");
      var url = currentUrl.substr(0,pos);
      if (history.pushState) {
        window.history.pushState({path:url},'',url);
      }
      return false;
    }
    $("tr.itemlist").hide();
    $("tr.itemlist").removeClass("hidden");
    $("tr.itemlist[series-id="+$(this).val()+"]").show();
    var currentUrl = window.location.href;

    var pos = currentUrl.indexOf("?");
    var url = currentUrl.substring(0,pos)+"?series="+$(this).val();
    if (history.pushState) {
      window.history.pushState({path:url},'',url);
    }
  })

  $(".viewall").click(function() {
    if($(this).parents("table:first").find(".hiddenrows").css("display")=='none') {
      $(this).parents("table:first").find(".hiddenrows").show();
      $(this).html("Hide &#9650;")
    } else {
      $(this).parents("table:first").find(".hiddenrows").hide();
      $(this).html("View All &#9660;")
    }
    readMore();
  })
  $(".actionmenuitem").click(function() {
    $(".actionmenuitem").removeClass("active");
    $(this).addClass("active");
    $(".actionview").removeClass("hidden").hide();
    $(".actionview[data-name='"+$(this).attr("data-val")+"']").show();
    setCookie("action-view", $(this).attr("data-val"), 90);
  })
  $(".schedulemenuitem").click(function() {
    $(".schedulemenuitem").removeClass("active");
    $(this).addClass("active");
    $(".scheduleview").removeClass("hidden").hide();
    $(".scheduleview[data-name='"+$(this).attr("data-val")+"']").show();
    setCookie("schedule-view", $(this).attr("data-val"), 90);
  })

  $(".sched-next").click(function() {
    // ajax to insert identical schedule record
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=schednext",
      data: {schedid : $this.attr("sched-id"), orderid: $this.attr("order-id"), hours: $this.data("hours")},
      type:'post',
      success: function(data){
//console.log(data);
        if(!isNaN(data)) {
          location.href=base_url+'schedule/edit/'+data;
        } else {
          setMssg('Looks like there was an error scheduling this.');
console.log(data);
        }
      }
    });

    // redirect to order page
  })

  if($("#date").length>0) {
    startTime();
  }
  if($("#qctimeout").length > 0) {
    var $t = $("#qctimeout");
    var qc = setInterval(checkQCInterval, 30000, $t);
  }

  function checkQCInterval($t) {
    $.ajax({
      url: base_url+"includes/ajax.php?action=qcinterval_check",
      data: {id : $t.attr("data-schedid")},
      type:'post',
      success: function(data){
        $t.html(data);
      }
    });

  }




/*
  $(".actionview, .scheduleview").on("click",".next,.prev",function() {
    $(".scheduleview").addClass("faded");
    var $this = $(this).parent(".calholder");
    var month = $(this).attr("data-month");
    var year = $(this).attr("data-year");
    var type = $(this).attr("data-type");
    var week = $(this).attr("data-week");
    var caltype = $(this).attr("data-caltype");
    var orderid = $(this).attr("data-order");
    $.ajax({
      url: base_url+"includes/calendar.php?month="+month+"&year="+year+"&type="+type+"&week="+week+"&caltype="+caltype+"&order="+orderid,
      type:'get',
      success: function(data){
        $this.html(data);
        //$this.find(".sched-line-empty").droppable(schedopt);
        $this.find(".emptyholder").droppable(schedopt);
        $(".scheduleview").removeClass("faded");

        // update query string
      }
    });
  })


  $(".gotocurrent").click(function() {
    $(".scheduleview").addClass("faded");
    var $this = $(this).parent().find(".calholder");
    var month = $(this).attr("data-month");
    var year = $(this).attr("data-year");
    var type = $(this).attr("data-type");
    var week = $(this).attr("data-week");
    var caltype = $(this).attr("data-caltype");
    var orderid = $(this).attr("data-order");

    $.ajax({
      url: base_url+"includes/calendar.php?month="+month+"&year="+year+"&type="+type+"&week="+week+"&caltype="+caltype+"&order="+orderid,
      type:'get',
      success: function(data){
        $this.html(data);
        $(".scheduleview").removeClass("faded");
      }
    });
  })
*/

  $(".add-dim-row").click(function(e) {
    e.preventDefault();
    var $tr = $("tr.dim-row:first").clone();
    $tr.find("input").val("");
    $tr.find("select").val("");
    $tr.insertAfter($("tr.dim-row:last"));
  })

  $(".hiddentable").click(function() {
    if($(this).parents("table:first").find(".trhidden").css("display")=="none") {
      $(this).parents("table:first").find(".trhidden").css("display","table-row");
      $(this).find("span.showhide").html("Show Less &#9650;");
    } else {
      $(this).parents("table:first").find(".trhidden").css("display","none");
      $(this).find("span.showhide").html("Show More &#9660;");
    }
  })

  $(".customersort").change(function() {
    var t = $(this).parents("form").find("input[name=type]").val();
    setCookie(t+"-view", $(this).parents("form").find("select[name=sort]").val(), 90);
//console.log(t+"-view",$(this).parents("form").find("select[name=sort]").val());
    $(this).parents("form").submit();
  })

  $(".show-report-criteria").click(function() {
    if($(".report-criteria").hasClass("report-criteria-closed")) {
      $(".report-criteria").removeClass("report-criteria-closed");
      $(this).html("Hide Report Criteria &#9650;")
    } else {
      $(".report-criteria").addClass("report-criteria-closed");
      $(this).html("Show Report Criteria &#9660;")
    }
  })

  $('.rep-viewmap').on("click", function (e) {
    e.preventDefault();

    var $this = $(this);
    $.ajax({
      type: "POST",
      cache: false,
      url: $(this).attr("href"),
      data: {locations: $(this).attr("data-locations")},
      success: function (data) {
        $.fancybox(data, {
          fitToView: false,
          autoSize: false,
          width:"95%",
          height:"95%"
        }); // fancybox
      } // success
    }); // ajax
  }); // on

  $(".selectall").click(function() {
    if($(this).find("input[type=checkbox]").is(":checked")) {
      $(this).parents(".rpt-options").find("input[type=checkbox]").each(function() {
        $(this).prop( "checked", false );
      })
    } else {
      $(this).parents(".rpt-options").find("input[type=checkbox]").each(function() {
        $(this).prop( "checked", true );
      })
    }
  })
  $(".regionbox").click(function() {
    var states = $(this).val().split(",");
    var $parent = $(this).parents(".rpt-options");

    if($(this).is(":checked")) {
      for (var i = 0; i < states.length; i++) {
        $parent.find("input[type=checkbox][value="+states[i]+"]").prop("checked",true);
      }
    } else {
      for (var i = 0; i < states.length; i++) {
        $parent.find("input[type=checkbox][value="+states[i]+"]").prop("checked",false);
      }
    }
  })

  $(".tierbox").click(function() {
    var min = parseInt($(this).attr("min"));
    var max = parseInt($(this).attr("max"));
    var $parent = $(this).parents(".rpt-options");

    if($(this).is(":checked")) {
      $parent.find("input[type=checkbox]").each(function() {
        if(parseInt($(this).val()) >= min && parseInt($(this).val()) <= max) {
          $(this).prop("checked",true);
        }
      })
    } else {
      $parent.find("input[type=checkbox]").each(function() {
        if(parseInt($(this).val()) >= min && parseInt($(this).val()) <= max) {
          $(this).prop("checked",false);
        }
      })
    }
  })



  $(".droppablewrap").each(function() {
    var cl = $(this).attr("data-name");
    $(this).find(".droppable").sortable({
      connectWith: ".droppable[data-name="+cl+"]",
      forcePlaceholderSize: true,
      tolerance: "pointer",
      cursor:"crosshair",
      receive: function( e, ui ) {
//console.log(e.toElement.dataset.parent, e.target.dataset.name);
        if(e.toElement.dataset.parent != e.target.dataset.name) {
          $(ui.sender[0]).append($(this).find("li"));
        }
      },
      over: function( e, ui ) {
console.log(e);
        $("ul.droppable").removeClass("ui-state-hover");
        if(e.toElement.dataset.parent == e.target.dataset.name) {
          $(e.target).addClass("ui-state-hover")
        }
      },
      stop: function( e, ui ) {
        $("ul.droppable").removeClass("ui-state-hover");
        var $t = $(ui.item[0]).parents("tr:first");
        if($t.attr("data-type")=="lines") {

          $t.find("td").not(".item").each(function() {
            var $this = $(this);
            var v = '';
            var t = $(this).attr("data-type");

            $this.find("li").each(function() {
              v = v + $(this).attr("data-id")+",";
            })
//console.log(t+":"+v);
//            $("input[name=dp_lines]").attr("data-"+t,v);
            $t.attr("data-"+t,v);
          })

        } else {
          var id = $t.attr("data-name");

          $t.find("td").not(".item").each(function() {
            var $this = $(this);
            var v = '';
            var t = $(this).attr("data-type");

            $this.find("li").each(function() {
              v = v + $(this).attr("data-id")+",";
            })
  //console.log(t+":"+v);
//            $("input[data-id="+id+"]").attr("data-"+t,v);
            $t.attr("data-"+t,v);
          })
        }
      }
    });
  })

  $("input#password").change(function() {
    if($(this).prop("checked")) {
      $('#passwordModal').modal();
    }
  })

  $(".password-btn").click(function() {
    if($(this).data("action")=='undo') {
      if(!$('input#password').prop('checked')) {
        $('input#password').prop('checked',true);
      } else {
        $('input#password').prop('checked', false);
      }
    }
    $('#passwordModal').modal('toggle');
  })


  $(".typedup").on("click",function() {
    var $t = $(this).parents("tr:first").clone();
    $t.insertAfter($(this).parents("tr:first"));

    var cl = $(this).parents("tr:first").attr("data-name");

    $t.find(".droppable").sortable({
      connectWith: ".droppable[data-name="+cl+"]",
      forcePlaceholderSize: true,
      tolerance: "pointer",
      cursor:"crosshair",
      receive: function( e, ui ) {
        if(e.toElement.dataset.parent != e.target.dataset.name) {
          $(ui.sender[0]).append($(this).find("li"));
        }
      },
      over: function( e, ui ) {
  //console.log(e.toElement.dataset.parent, e.target.dataset.name);
  //console.log(e);
        $("ul.droppable").removeClass("ui-state-hover");
        if(e.toElement.dataset.parent == e.target.dataset.name) {
          $(e.target).addClass("ui-state-hover")
        }
      },
      stop: function( e, ui ) {
        $("ul.droppable").removeClass("ui-state-hover");
        var $t = $(ui.item[0]).parents("tr:first");
        if($t.attr("data-type")=="lines") {

          $t.find("td").not(".item").each(function() {
            var $this = $(this);
            var v = '';
            var t = $(this).attr("data-type");

            $this.find("li").each(function() {
              v = v + $(this).attr("data-id")+",";
            })
  //console.log(t+":"+v);
            $("input[name=dp_lines]").attr("data-"+t,v);
            $t.attr("data-"+t,v);
          })

        } else {
          var id = $t.attr("data-name");

          $t.find("td").not(".item").each(function() {
            var $this = $(this);
            var v = '';
            var t = $(this).attr("data-type");

            $this.find("li").each(function() {
              v = v + $(this).attr("data-id")+",";
            })
  //console.log(t+":"+v);
            $("input[data-id="+id+"]").attr("data-"+t,v);
            $t.attr("data-"+t,v);
          })
        }
      }
    });


  })

  $("select[name=order-type]").on("change", function() {
    $(".order-type").removeClass("show");
    $(".order-type[data-type="+$(this).val()+"]").addClass("show");
  })
  $(".add-order-material").click(function(e) {
    e.preventDefault();
    $t = $(".material-row:first").clone();
    $t.find("input").val("");
    $t.insertBefore($(this).parents(".row:first"));
  })

  $(".saveprofile").click(function() {
    var d = [];
    $("tr.droppablewrap").each(function() {
      var tope = {};
      if($(this).attr("name")=="dp_lines") {
        tope.type="lines";
      } else {
        tope.type=$(this).data("id");
        tope.id = $(this).attr("data-id");
      }
      var set = 0;
      if($(this).attr("data-allow")!='' && typeof $(this).attr("data-allow") != "undefined") {
        set = 1;
        var allow = {};
        allow.val = $(this).attr("data-allow");
        tope.allow = allow;
      }
      if($(this).attr("data-deny")!='' && typeof $(this).attr("data-deny") != "undefined") {
        set = 1;
        var deny = {};
        deny.val = $(this).attr("data-deny");
        tope.deny = deny;
      }

      if(set > 0) {
        d.push(tope);
      }

    })
//console.log(d);
    var id = $(this).data("id");
    v = JSON.stringify(d);

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=dieprofile",
      data: {val : v, id: id},
      type:'post',
      success: function(data){
console.log(data);
        if(data==1) {
          location.reload();
        }
      }
    });

  })

  $(".completebox").click(function(e){
    e.preventDefault();
    var $this = $(this);
console.log($this.attr("data-id"));
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=completebox",
      data: {id: $this.attr("data-id")},
      dataType: "html",
      type:'post',
      success: function(data){
console.log(data);
        if(data!='') {
          
        }
      }
    });
  })


  $(".createorder").click(function() {
// ajax to insert order
// success: redirect to that order page
    var form = $('#createorderfrm');

    $(".req").each(function() {
      if($(this).val()=='') {
        $(this).addClass('error');
      }
    })
    if($(".error").length>0) {
      setMssg('Please complete all required fields');
      $(".error:first").focus();
      return false;
    }
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=createorder",
      data: form.serialize(),
      dataType: "html",
      type:'post',
      success: function(data){
        if(data!='') {
          location.href=base_url+'orders/view/'+data;
        }
      }
    });
  })



  $("#lineModal").on('show.bs.modal', function(e) {
    $(this).find(".modal-header span.title").html(e.relatedTarget.dataset.action);
    $(this).find("input[name=type]").val(e.relatedTarget.dataset.action);
  });


  $(".ordercal .sched-line-empty").click(function() {
    var $this = $(this);

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=schedorder",
      data: {date: $this.data("date"), line: $this.data("line"), orderid: $("input[name=id]").val(), length: $("input[name=hours]").val()},
      dataType: "html",
      type:'post',
      success: function(data){
console.log(data);
        if(data!='') {
          location.href=base_url+'schedule/edit/'+data;
        }
      }
    });
  })

  $(".saveschedequip").click(function() {
    var topobj = [];
    var error = 0;
    var schedid = $(this).parents(".modal:first").find("input[name=id]").val();
    var orderid = $(this).parents(".modal:first").find("input[name=order_id]").val();
    $("select.eqselect").each(function() {
      var type = $(this).data("type");
      if($(this).val()=='' || $(this).val()==null) {
        error = 1;
        $(this).parents("tr:first").addClass("error");
      } else {
        var obj = {};
        obj.type = type;
        obj.value = $(this).val();
//console.log(obj);
        topobj.push(obj);

      }
    })


    var v = JSON.stringify(topobj);
    var date = $("input[name=sched_starttime]").val();
    var time = $("select[name=start_time]").val();
    var hours = $("input[name=hours]").val();
    var setup = $("input[name=setup]").val();
    var sched_setup = '';
    if($("input[name=sched_setup]").is(':checked')) {
      sched_setup = 1;
    }

    var myCheckboxes = new Array();
    $("input.other-orders:checked").each(function() {
       myCheckboxes.push($(this).val());
    });

    if(error>0) {
      setMssg("Please fill in all equip.");
    } else {
      $.ajax({
        url: base_url+"includes/ajax.php?action=save&type=saveschedequip",
        data: {
          id: schedid,
          val: v,
          date: date,
          time: time,
          hours: hours,
          setup: setup,
          sched_setup: sched_setup,
          others: myCheckboxes
        },
        dataType: "html",
        type:'post',
        success: function(data){
console.log(data);
          if(data=='1') {
            location.href=window.location.href;
          }
        }
      });
    }

  })

  $('.unsched-collapse').on('hidden.bs.collapse', function () {
    $("a#"+$(this).data("btn")).text("View More +");
  })
  $('.unsched-collapse').on('shown.bs.collapse', function () {
    $("a#"+$(this).data("btn")).text("View Less -");
  })

  $(".modal").on("shown.bs.modal", function(e) {
    $('input:not([readonly="readonly"]):visible:enabled:first', e.target).not('.datepicker').focus();
  })


  $("#scheduleModal").on("click", ".unschedjob", function() {
    uncheduleOrder($(this));
  })

  $(".cancelschedequip").click(function() {
    if($(this).parents(".modal-content").find("input[name=new]").val() == 1) {
      uncheduleOrder($(this).parents(".modal-content").find(".unschedjob"));
    } else {
      $("#scheduleModal").modal("hide"); 
    }
  })

  function uncheduleOrder($t) {
    $(".confirmtext").text("Are you sure you want to unschedule this job?");
    $(".confirmbtn").show();
    $(".confirm-yes").attr("data-id",$t.attr("data-id")).attr("data-action","unschedule");
    $(".overlay").fadeIn("fast");
  }

  $(".price-toggle").click(function() {
    $(".price-toggle").removeClass("selected");
    $(this).addClass("selected");
    $("table.pricing-table").hide();
    $("table."+$(this).data("id")).show();
  })

  $(".calcups").click(function() {

    $('#shippingmodal').modal()

    var weight = $(this).data("weight");
    var zip = $(this).data("zip");
    var id = $(this).data("id");
    $(".shiptable").html('<tr><td><div class="loader">Loading...</div></td></tr>').fadeTo("fast",.4);
    $.ajax({
      url: base_url+"includes/upsQuote.php?id=$id&weight=$weight&zip=$zip",
      //url: base_url+"includes/ajax.php?action=get&type=getFedExQuote",
      data: {
        weight: weight,
        zip: zip,
        id: id
      },
      type:'post',
      success: function(data){
console.log(data);
        if(data!='') {
          $(".shiptable").html(data).fadeTo("fast",1);
        }
      }
    });
  })

  $("select[name=proj-shippingcontact]").change(function() {
    var name = $('option:selected', this).data('name');
    var phone = $('option:selected', this).data('phone');

    $("input[name=wpp_shipping_contact]").val(name);
    $("input[name=wpp_shipping_phone]").val(phone);
  })

  $("select[name=proj-billingcontact]").change(function() {
    var name = $('option:selected', this).data('name');
    var email = $('option:selected', this).data('email');

    $("input[name=wpp_billing_contact]").val(name);
    $("input[name=wpp_billing_email]").val(email);
  })

  $("select[name=proj-purchcontact]").change(function() {
    $(".req").removeClass("error");
    var name = $('option:selected', this).data('name');
    var email = $('option:selected', this).data('email');

    $("input[name=wpp_purch_name]").val(name);
    $("input[name=wpp_purch_email]").val(email);
  })

  $("select[name=proj-apcontact]").change(function() {
    $(".req").removeClass("error");
    var name = $('option:selected', this).data('name');
    var email = $('option:selected', this).data('email');

    $("input[name=wpp_payables_name]").val(name);
    $("input[name=wpp_payables_email]").val(email);
  })

  $("select[name=fa-filter-type]").change(function() {
    if($(this).val() == '') {
      $(".filter-row").show();  
      return;
    }
    $(".filter-row").hide();
    $(".filter-row[data-type="+$(this).val()+"]").show();
  });

  $(".dismissaction,.dismissall").click(function(e) {
    e.preventDefault();
    var id = $(this).data("id");
    var $this = $(this);
    $.ajax({
      url: base_url+"includes/ajax.php?action=dismiss",
      data: {
        id: id
      },
      type:'post',
      success: function(data){
//console.log(data);
        setMssg(data);
        if(id == 'all') {
          $(".dismiss-action-row").fadeOut();
        } else {
          $this.parents(".dismiss-action-row").fadeOut();
        }
      }
    });
  })
/*
  $("select[name=doc_type]").change(function() {
    var doc = $(this).data("id");
    var type = $(this).val();
    var $p = $(this).parents("tr:first");
    var t = $( "select[name=doc_type] option:selected" ).text()

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=doctype",
      data: {
        type_id: type,
        doc_id: doc
      },
      type:'post',
      success: function(data){
//console.log(data);
        setMssg(data);
        $p.toggleClass("editing");
        $p.find(".doc-type-value").html(t);
      }
    });

  })
*/

  $("#save-leads-quote").on("click", function() {
    var id = $("input[name^=linkedquote]:checked").val();
    var name = $("input[name^=linkedquote]:checked").attr('data-name');
    $("input[name=leads_wpq_id]").val(id);
    $(".lead-quote").html('<a href="'+base_url+'/wallprotext/quotes/view/'+id+'" target="_blank">'+name+'</a>')
    $("#linkQuote").modal('hide');
  })


  $(".doc-table").on("click", ".save-doc", function() {
    var $p = $(this).parents("tr:first");

    var doc = $(this).data("doc-id");
    var type = $p.find("select[name=doc_type]").val();
    var cat = $p.find("select[name=doc_cat]").val();
    var t = $p.find( "select[name=doc_type] option:selected" ).text();
    var c = $p.find( "select[name=doc_cat] option:selected" ).text();

    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=doctype",
      data: {
        type_id: type,
        cat_id: cat,
        doc_id: doc
      },
      type:'post',
      success: function(data){
        setMssg(data);
        $p.toggleClass("editing");
        $p.find(".doc-type-value").html(t);
        $p.find(".doc-cat-value").html(c);
      }
    });

  })

  $(".edit-order-item-text").on("blur", function() {
    var id = $(this).parents("tr:first").attr("data-id");
    var field = $(this).attr("name");
    var value = $(this).val();
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=orderdetail",
      data: {
        id: id,
        field: field,
        value: value
      },
      type:'post',
      success: function(data){
        setMssg(data);
      }
    });
  })

  $(".edit-order-item-check").on("change", function() {
    var id = $(this).parents("tr:first").attr("data-id");
    var field = $(this).attr("name");
    var value = $(this).is(":checked")?1:0;
    
    $.ajax({
      url: base_url+"includes/ajax.php?action=save&type=orderdetail",
      data: {
        id: id,
        field: field,
        value: value
      },
      type:'post',
      success: function(data){
        setMssg(data);
      }
    });
  })

  $(".edit-custcolor").click(function(e) {
    e.preventDefault();
    var id = $(this).attr("data-id");

    $.ajax({
      url: base_url+"includes/ajax.php?action=get&type=custcolor",
      data: {
        custcol_id: id
      },
      type:'post',
      success: function(data){
        var d = $.parseJSON(data);
console.log(d);
        $("#addcolor").find("input[name=color-data]").val(data);
        setCustomerColorData(d[0], $("#addcolor"));
        $("#addcolor").modal('show');
      }
    });
  })

  $(".add-custcolor-reading").click(function(e) {
    e.preventDefault();
    var id = $(this).attr("data-id");

    $.ajax({
      url: base_url+"includes/ajax.php?action=get&type=custcolor",
      data: {
        custcol_id: id
      },
      type:'post',
      success: function(data){
        var d = $.parseJSON(data);
console.log(d);
        $("#qc_record").find(".custcol_delete").remove();
        $("#qc_record").find(".modal-title").html('Add Reading:  '+d[0].color);
        $("#qc_record").find("input[name=qc_c_obs_qc_c_id]").val(d[0].custcol_id);
        $("#qc_record").find("input[name=qc_c_obs_nom_l]").val(d[0].custcol_l);
        $("#qc_record").find("input[name=qc_c_obs_nom_a]").val(d[0].custcol_a);
        $("#qc_record").find("input[name=qc_c_obs_nom_b]").val(d[0].custcol_b);
        $("#qc_record").find("input[name=qc_c_obs_nom_de]").val(d[0].custcol_de);
        $("#qc_record").find("input[name=qc_c_obs_nom_decmc]").val(d[0].custcol_decmc);

        $("#qc_record").find("input[name=qc_c_obs_tol_l]").val(d[0].custcol_l_tol);
        $("#qc_record").find("input[name=qc_c_obs_tol_a]").val(d[0].custcol_a_tol);
        $("#qc_record").find("input[name=qc_c_obs_tol_b]").val(d[0].custcol_b_tol);
        $("#qc_record").find("input[name=qc_c_obs_tol_de]").val(d[0].custcol_de_tol);
        $("#qc_record").find("input[name=qc_c_obs_tol_decmc]").val(d[0].custcol_decmc_tol);

        $("#qc_record").find(".spectro").html(d[0].eq_name);

        $("#qc_record").modal('show');
      }
    });
  })

  function setCustomerColorData(d,target) {
    $(target).find(".modal-title").html('Edit '+d.color);
    $(target).find(".custcol_delete").remove();
    $(target).find("input[name=custcol_id]").val(d.custcol_id);
    $(target).find("input[name=custcol_color_no]").val(d.custcol_col_no);
    $(target).find("input[name=custcol_base_resin_no]").val(d.custcol_base_resin_no);
    $(target).find("input[name=custcol_l]").val(d.custcol_l);
    $(target).find("input[name=custcol_a]").val(d.custcol_a);
    $(target).find("input[name=custcol_b]").val(d.custcol_b);
    $(target).find("input[name=custcol_de]").val(d.custcol_de);
    $(target).find("input[name=custcol_decmc]").val(d.custcol_decmc);
    $(target).find("input[name=custcol_l_tol]").val(d.custcol_l_tol);
    $(target).find("input[name=custcol_a_tol]").val(d.custcol_a_tol);
    $(target).find("input[name=custcol_b_tol]").val(d.custcol_b_tol);
    $(target).find("input[name=custcol_de_tol]").val(d.custcol_de_tol);
    $(target).find("input[name=custcol_decmc_tol]").val(d.custcol_decmc_tol);
    $(target).find("textarea[name=custcol_desc]").val(d.custcol_desc);
    $(target).find("select[name=custcol_spectro]").val(d.custcol_spectro);
    $(target).find("input[name=color_no]").val(d.color);
    $(target).find("input[name=resin_no]").val(d.resin);
    $(target).find("input[name=custcol_spectro_file]").val(d.custcol_spectro_file);

    $(target).find(".modal-footer").prepend('<a href="#" class="mr-auto text-danger custcol_delete" data-id="'+d.custcol_id+'">Delete Customer Color</a>');
  }


  $('#addcolor').on('hide.bs.modal', function (e) {
    $("#addcolor").find(".modal-title").html('New Color');
    $("#custcolor_form")[0].reset();
    $("#addcolor").find("input[name=custcol_id]").val(0);
    $("#addcolor").find("input[name=custcol_color_no]").val(0);
    $("#addcolor").find("input[name=custcol_base_resin_no]").val(0);
    $(".custcol_delete").remove();
  })

  $("#addcolor").on("click", ".custcol_delete", function(e) {
    e.preventDefault();
    var id = $(this).attr("data-id");

    $.ajax({
      url: base_url+"includes/ajax.php?action=delete&target=custcolor",
      data: {
        id: id
      },
      type:'post',
      success: function(data){
        $('#addcolor').modal("hide");
        setMssg(data);
        $("tr[data-id="+id+"]").fadeOut();
      }
    });
  })



  $("#addDoc").on("click", ".doc_delete", function(e) {
    e.preventDefault();
    var id = $(this).attr("data-id");

    $.ajax({
      url: base_url+"includes/ajax.php?action=delete&target=doc_center",
      data: {
        id: id
      },
      type:'post',
      success: function(data){
        $('#addDoc').modal("hide");
        setMssg(data);
        $("tr[data-id="+id+"]").fadeOut();
      }
    });
  })


  $('#addDoc').on('hide.bs.modal', function (e) {
    $("#addDoc").find(".old-tags").remove();
    $("#addDoc").find(".modal-title").html('New Document');
    $("#doc_form")[0].reset();
    $("#addDoc").find("input[name=dc_id]").val(0);
    $(".doc_delete").remove();
  })

  $(".doc_cat_filter").change(function() {
    var cats = $(this).val();
    $(".doc_list option").hide();
    for (var i = 0; i < cats.length; i++) {
      $(".doc_list option[data-cat="+cats[i]+"]").show();
    }
  })

  $("input[name=proc_type]").change(function() {
    if($(this).val() == 'link') {
      $(".proc_link").show();
      $(".proc_doc").hide();
    } else {
      $(".proc_link").hide();
      $(".proc_doc").show();      
    }
  })

/*
  $("#qc_length").blur(function() {
    $(".matrix-cell").html('');
    var val = $(this).val();
    $(".matrix-cell").each(function() {
      if(val > parseFloat($(this).data("lo")) && val <= parseFloat($(this).data("hi"))) {
        $(this).html("&times;");
        return;
      }
    })
  })
*/
/*
  $("#color_std").on("change",function() {

    $("input[name=qc_c_l]").val($("#color_std option:selected").attr("data-l"));
    $("input[name=qc_c_a]").val($("#color_std option:selected").attr("data-a"));
    $("input[name=qc_c_b]").val($("#color_std option:selected").attr("data-b"));
  });
*/
  $("#qc_spectro_select").on("change",function() {
    $("input[name=qc_c_custcol_id]").val($("#qc_spectro_select option:selected").attr("data-custcol"));
    $("input[name=qc_c_obs_nom_l]").val($("#qc_spectro_select option:selected").attr("data-l"));
    $("input[name=qc_c_obs_nom_a]").val($("#qc_spectro_select option:selected").attr("data-a"));
    $("input[name=qc_c_obs_nom_b]").val($("#qc_spectro_select option:selected").attr("data-b"));
    $(".nom_l").html($("#qc_spectro_select option:selected").attr("data-l"));
    $(".nom_a").html($("#qc_spectro_select option:selected").attr("data-a"));
    $(".nom_b").html($("#qc_spectro_select option:selected").attr("data-b"));
    $(".tol_l").html($("#qc_spectro_select option:selected").attr("data-l-tol"));
    $(".tol_a").html($("#qc_spectro_select option:selected").attr("data-a-tol"));
    $(".tol_b").html($("#qc_spectro_select option:selected").attr("data-b-tol"));
    $(".tol_de").html($("#qc_spectro_select option:selected").attr("data-de-tol"));
    $(".tol_decmc").html($("#qc_spectro_select option:selected").attr("data-decmc-tol"));
    //$("#add-reading-box").removeClass("invisible");
  });

  $(".add-qc").click(function(e) {
    e.preventDefault();
    var $t = $(this).parents(".row-striped:first").find(".row:first").clone();
    var $this = $(this);
    $t.find("input:not(input[name^=type])").each(function() {
      $(this).val('');
    })
    $t.find("input[name^=qc_a_id]").val('0');

    $t.insertBefore($this);

    $t.find("input[type=text]:first").focus();
  })

  $(".del-qc").click(function(e) {
    e.preventDefault();
    var $t = $(this).parents(".row:first");
    $t.find("input[name^=qc_a_id]").val($t.find("input[name^=qc_a_id]").val()+"_del");
    $t.fadeOut();
  })

  $(".addffrecord").click(function(e) {
    e.preventDefault();
    var $t = $(this).parents(".modal-body:first").find(".card:last").clone();
    $t.find("input").val('').find("select").prop("selectedIndex",0).find("input^=[qc_ff_id]").val('');
    var i = $t.attr("data-id");
    var j = parseInt(i)+1;
    $t.find(".card-header").find("h6").text("Fit & Function "+j);
    $t.find(".card-header").attr("id", "ffHeading"+j).attr("data-target", "#ffCollapse"+j).attr("aria-controls","ffCollapse"+j).attr("aria-expanded","true");
    $t.find(".collapse").attr("id", "ffCollapse"+j).attr("aria-labelledby", "ffHeading"+j)
    $t.attr("data-id",j);

    $t.insertBefore($(this).parents(".row:first"));
  })

  $( "table.procedures tbody" ).sortable({ 
    handle: '.handle',
    placeholder: "sortable-placeholder",
    update: function (event, ui) {
      var data = $(this).sortable('serialize');

      $.ajax({
        data: data,
        type: 'POST',
        url: base_url+"includes/ajax.php?action=sort&type=procedures",
        success: function(results) {
          setMssg(results);
        }
      });
    }
  });


  $('#addEditProcedure').on('hidden.bs.modal', function (e) {
    $(this).find("input[name=proc_id]").val('');
    $(this).find("select[name=dc_id]").val('');
    $(this).find("input[name=proc_url]").val('');
    $(this).find("input[name=proc_name]").val('');
    $(this).find("textarea[name=proc_description]").val('');
  })


  $(".edit-proc").click(function(e) {
    e.preventDefault();
    var $m = $("#addEditProcedure");
    var $p =$(this).parents("tr:first"); 
    $m.find("input[name=proc_id]").val($p.data("id"));
    $m.find("select[name=dc_id]").val($p.data("doc"));
    $m.find("input[name=proc_url]").val($p.data("url"));
    $m.find("input[name=proc_name]").val($p.data("name"));
    $m.find("textarea[name=proc_description]").val($p.data("description"));
    $("#addEditProcedure").modal('toggle');
    $("input[name=proc_type][value="+$p.data("type")+"]").click();
  })

  $("#addEditProcedure").on("click", ".delete-proc", function() {
    var $this = $(this);
    var id = $(this).parents("#addEditProcedure").find("input[name=proc_id]").val();
    $.ajax({
      url: base_url+"includes/ajax.php",
      data: {id: id, action: 'delete', target: 'procedure'},
      dataType: "html",
      success: function(data){
        if(data!="error") {
          setMssg(data);
          $('#addEditProcedure').modal("toggle");
          $("#globalDocCenter").find("tr[data-id="+id+"]").remove();
        } else {
          setMssg("Looks like there was an error deleting this procedure.");
        }
      }
    })
  })



}); /* document.ready */

function startTime() {
  var months = new Array("January","February","March","April","May","June","July","August","September","October","November","December");
  var today = new Date();
  var d = today.getDate();
  var mo = today.getMonth();
  var y = today.getFullYear();
  var h = today.getHours();
  var m = today.getMinutes();
  var ampm = h >= 12 ? 'pm' : 'am';
  h = h % 12;
  h = h ? h : 12; // the hour '0' should be '12'

  m = checkTime(m);
  document.getElementById('date').innerHTML =
  months[mo] + " " + d + ", " + y + " " + h + ":" + m+ampm;
  var t = setTimeout(startTime, 3000);
}
function checkTime(i) {
  if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
  return i;
}
function setCookie(cname, cvalue, exdays) {
  var d = new Date();
  d.setTime(d.getTime() + (exdays*24*60*60*1000));
  var expires = "expires="+d.toUTCString();
  document.cookie = cname + "=" + cvalue + "; " + expires;
}
function getCookie(cname) {
  var name = cname + "=";
  var ca = document.cookie.split(';');
  for(var i=0; i<ca.length; i++) {
    var c = ca[i];
    while (c.charAt(0)==' ') c = c.substring(1);
    if (c.indexOf(name) == 0) return c.substring(name.length,c.length);
  }
  return "";
}
function checkCookie(cname) {
  var c = getCookie(cname);
  if(cname=='actionmenu') {
    if (c != "") {
      
    } else{
      c = prompt("Please enter your name:", "");
      if (c != "" && c != null) {
        setCookie(cname, c, 365);
      }
    }
  }
}