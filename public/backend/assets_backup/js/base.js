/**
 * AdminLTE Demo Menu
 * ------------------
 * You should not use this file in production.
 * This file is for demo purposes only.
 */
(function ($) {
  'use strict'

  var $sidebar   = $('.control-sidebar')
  var $container = $('<div />', {
    class: 'p-3'
  })

  $sidebar.append($container)

  var navbar_dark_skins = [
    'bg-primary',
    'bg-info',
    'bg-success',
    'bg-danger'
  ]

  var navbar_light_skins = [
    'bg-warning',
    'bg-white',
    'bg-gray-light'
  ]

  $container.append(
    '<h5>Customize AdminLTE</h5><hr class="mb-2"/>'
    + '<h6>Navbar Variants</h6>'
  )

  var $navbar_variants        = $('<div />', {
    'class': 'd-flex'
  })
  var navbar_all_colors       = navbar_dark_skins.concat(navbar_light_skins)
  var $navbar_variants_colors = createSkinBlock(navbar_all_colors, function (e) {
    var color = $(this).data('color')
    console.log('Adding ' + color)
    var $main_header = $('.main-header')
    $main_header.removeClass('navbar-dark').removeClass('navbar-light')
    navbar_all_colors.map(function (color) {
      $main_header.removeClass(color)
    })

    if (navbar_dark_skins.indexOf(color) > -1) {
      $main_header.addClass('navbar-dark')
      console.log('AND navbar-dark')
    } else {
      console.log('AND navbar-light')
      $main_header.addClass('navbar-light')
    }

    $main_header.addClass(color)
  })

  $navbar_variants.append($navbar_variants_colors)

  $container.append($navbar_variants)

  var $checkbox_container = $('<div />', {
    'class': 'mb-4'
  })
  var $navbar_border = $('<input />', {
    type   : 'checkbox',
    value  : 1,
    checked: $('.main-header').hasClass('border-bottom'),
    'class': 'mr-1'
  }).on('click', function () {
    if ($(this).is(':checked')) {
      $('.main-header').addClass('border-bottom')
    } else {
      $('.main-header').removeClass('border-bottom')
    }
  })
  $checkbox_container.append($navbar_border)
  $checkbox_container.append('<span>Navbar border</span>')
  $container.append($checkbox_container)


  var sidebar_colors = [
    'bg-primary',
    'bg-warning',
    'bg-info',
    'bg-danger',
    'bg-success'
  ]

  var sidebar_skins = [
    'sidebar-dark-primary',
    'sidebar-dark-warning',
    'sidebar-dark-info',
    'sidebar-dark-danger',
    'sidebar-dark-success',
    'sidebar-light-primary',
    'sidebar-light-warning',
    'sidebar-light-info',
    'sidebar-light-danger',
    'sidebar-light-success'
  ]

  $container.append('<h6>Dark Sidebar Variants</h6>')
  var $sidebar_variants = $('<div />', {
    'class': 'd-flex'
  })
  $container.append($sidebar_variants)
  $container.append(createSkinBlock(sidebar_colors, function () {
    var color         = $(this).data('color')
    var sidebar_class = 'sidebar-dark-' + color.replace('bg-', '')
    var $sidebar      = $('.main-sidebar')
    sidebar_skins.map(function (skin) {
      $sidebar.removeClass(skin)
    })

    $sidebar.addClass(sidebar_class)
  }))

  $container.append('<h6>Light Sidebar Variants</h6>')
  var $sidebar_variants = $('<div />', {
    'class': 'd-flex'
  })
  $container.append($sidebar_variants)
  $container.append(createSkinBlock(sidebar_colors, function () {
    var color         = $(this).data('color')
    var sidebar_class = 'sidebar-light-' + color.replace('bg-', '')
    var $sidebar      = $('.main-sidebar')
    sidebar_skins.map(function (skin) {
      $sidebar.removeClass(skin)
    })

    $sidebar.addClass(sidebar_class)
  }))

  var logo_skins = navbar_all_colors
  $container.append('<h6>Brand Logo Variants</h6>')
  var $logo_variants = $('<div />', {
    'class': 'd-flex'
  })
  $container.append($logo_variants)
  var $clear_btn = $('<a />', {
    href: 'javascript:void(0)'
  }).text('clear').on('click', function () {
    var $logo = $('.brand-link')
    logo_skins.map(function (skin) {
      $logo.removeClass(skin)
    })
  })
  $container.append(createSkinBlock(logo_skins, function () {
    var color = $(this).data('color')
    var $logo = $('.brand-link')
    logo_skins.map(function (skin) {
      $logo.removeClass(skin)
    })
    $logo.addClass(color)
  }).append($clear_btn))

  function createSkinBlock(colors, callback) {
    var $block = $('<div />', {
      'class': 'd-flex flex-wrap mb-3'
    })

    colors.map(function (color) {
      var $color = $('<div />', {
        'class': (typeof color === 'object' ? color.join(' ') : color) + ' elevation-2'
      })

      $block.append($color)

      $color.data('color', color)

      $color.css({
        width       : '40px',
        height      : '20px',
        borderRadius: '25px',
        marginRight : 10,
        marginBottom: 10,
        opacity     : 0.8,
        cursor      : 'pointer'
      })

      $color.hover(function () {
        $(this).css({ opacity: 1 }).removeClass('elevation-2').addClass('elevation-4')
      }, function () {
        $(this).css({ opacity: 0.8 }).removeClass('elevation-4').addClass('elevation-2')
      })

      if (callback) {
        $color.on('click', callback)
      }
    })

    return $block
  }


})(jQuery)

function readURL(input) {
    console.log('abc');
    $('.custom-file-label').hide();

    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            // Directly find the #pre_image element
            $('#pre_image').attr('src', e.target.result);
            $('#pre_image').show(); // Show the image once loaded
        }

        reader.readAsDataURL(input.files[0]); // Read the selected file
    }
}

$(document).ready(function(){
  $(document).on('click','.recordDelete', function(){
    var url = $(this).data('url');
    $('#myModal').find('form').attr('action',url);
    $('#myModal').modal('show');
  });

  $('.select-search').select2();

 // console.log(dashboard.getViewName());
  //Register list all events.
  if (dashboard.getViewName() == 'listall'){
   // console.log(dashboard.getViewName());
    let container = dashboard.getListViewContainer();
    dashboard.registerListMassSelectAll(container);
    dashboard.registerListRecordCheckBoxClick(container);
    dashboard.RegiaterMassDeleteFunction(container)
  }
 // console.log('jenthan');

  if (dashboard.getModelName() == 'Lead') {
    if (dashboard.getViewName() == 'list') {
      // console.log(dashboard.getViewName());
      let container = dashboard.getListViewContainer();
      dashboard.registerListMassSelectAll(container);
      dashboard.registerListRecordCheckBoxClick(container);
      dashboard.RegiaterMassDeleteFunction(container)
    }
      dashboard.Leadfollowup();
      dashboard.AddSMCteamLeader();
 }

  if(dashboard.getModelName() == 'User'){
      dashboard.getUserDepartment();
  }

    if(dashboard.getModelName() == 'Client'){
        dashboard.Clientfollowup();
    }

    });

let dashboard = {
  getModelName: function () {
    return $(document).find('#moduleName').val();
  },
  getViewName: function(){
    return $(document).find('#view').val();
  },
  getListViewContainer: function(){
    return $("#listview-table");
  },

    registerListMassSelectAll: function(container){
      let thisInstance = this;
      container.on('click','.selectAllRecords', function(){
        if($(this).prop('checked')){
          container.find(".selectRecords").prop('checked', true);
          thisInstance.showMassDeletedIcon(container);
        }else{
          container.find(".selectRecords").prop('checked', false);
          thisInstance.hideMassDeleteIcon(container);
        }
      });
    },
    hideMassDeleteIcon: function(container){
      container.find('.recordMassDelete').hide();
    },
    showMassDeletedIcon: function(container){
      container.find('.recordMassDelete').show();
    },
    registerListRecordCheckBoxClick: function(container){
      let thisInstance = this;
      container.on('click', '.selectRecords', function () {
        //console.log('jenthan');
        if ($(this).prop('checked')) {
          thisInstance.showMassDeletedIcon(container);
        } else {
          container.find(".selectAllRecords").prop('checked', false);
          let isSelected = false;
          $.each(container.find(".selectRecords"), function(index, element){
            if($(element).prop('checked')){
              isSelected = true;
            }
          });
          if(isSelected){
            thisInstance.showMassDeletedIcon(container);
          }else{
            thisInstance.hideMassDeleteIcon(container);
          }
        }
      });
    },
    RegiaterMassDeleteFunction:function (container) {
      let thisInstance = this;
      let delatedRecoardArray = [];
      container.on('click', '.recordMassDelete', function () {
        if (confirm("Are you confirm to Active All Selected Recoards ?")) {
          delatedRecoardArray = [];
          $.each(container.find(".selectRecords"), function (index, element) {
            if ($(element).prop('checked')) {
              //  console.log('index',index,'element',element);
              let dataId = $(element).data('id');
              delatedRecoardArray.push(dataId);
            }
          });
          // console.log('view',thisInstance.getViewName(),'model',thisInstance.getModelName());
          let modelName = thisInstance.getModelName();
          let viewName = thisInstance.getViewName();

          let url = '/' + modelName + '/MassDelete';
          $.ajax({
            url: url,
            type: 'get',
            data: {
              // _token: '{{ csrf_token() }}',
              records: delatedRecoardArray
            },
            success: function (response) {
              console.log('response',response.data);
              location.reload();
            },
            error: function (error) {
              console.log('response', response.data);
            location.reload();
            }
          });
        }

       // $('#myModal2').modal('show');



      });




    },

    Leadfollowup: function(container){
      let lead_status_select = $('#leads_status');
        let lead_status_val = $('#leads_status').val();

        let payment_status_select = $('#payment_status');
        let payment_status_val = $('#payment_status').val();

        lead_status_select.change(function() {
            var status = $(this).val();

            if (status == 'follow_up'){
                $('.followupfield').show();
            }else{
                $('.followupfield').hide();
            }
        });

        if(lead_status_val == 'follow_up'){
            $('.followupfield').show();
        }else{
            $('.followupfield').hide();
        }

        payment_status_select.change(function() {
            var status = $(this).val();

            if (status == 1){
                $('.paymentfield').show();
            }else{
                $('.paymentfield').hide();
            }
        });

        if(payment_status_val == 1){
            $('.paymentfield').show();
        }else{
            $('.paymentfield').hide();
        }

        $('.followup_status_update').click(function() {
            var followupId = $(this).data('followupid'); // Get the data-depositId value

            $('#popupfollowupId').val(followupId);

            $('#addFollowupStatus').modal('show');
        });

    },

    getUserDepartment: function(container){
        let user_type_select = $('#user_type');

        user_type_select.change(function() {
            var status = $(this).val();

            if(status == 'ratationmanager' || status == 'ratationagent'){

                $('#branch').empty();

                $('#branch').append('<option value="BMC" selected>BMC</option>');
            }else if(status == 'salesmanager' || status == 'salesagent'){
                $('#branch').empty();

                $('#branch').append('<option value="SMC" selected>SMC</option>');
            }

            // Trigger select2 to reflect the changes
            $('#branch').trigger('change');

        });

    },

    AddSMCteamLeader: function(){
      var paymentaccepted = $('#team_lead_accept_status');
        paymentaccepted.change(function() {
            var status = $(this).val();

            if(status == 1){
                $('#addSMCLead').modal('show');
            }

        });

    },

    Clientfollowup: function(){
        let lead_status_select = $('#leads_status');
        let lead_status_val = $('#leads_status').val();

        let payment_status_select = $('#create_payment_status');
        let payment_status_val = $('#payment_status').val();

        let pending_payment_select = $('#pending_payment_status');
        let withdraw_select = $('#withdraw_status');

        lead_status_select.change(function() {
            var status = $(this).val();

            if (status == 'active'){
                $('.followupfield').show();
            }else{
                $('.followupfield').hide();
            }
        });

        if(lead_status_val == 'active'){
            $('.followupfield').show();
        }else{
            $('.followupfield').hide();
        }

        payment_status_select.change(function() {
            var status = $(this).val();
            if(payment_status_val == 1){
              if (status == 1){
                $('.paymentfield').show();
              }else{
                  $('.paymentfield').hide();
              }
            }
        });

        $('.deposit_status_update').click(function() {
            var depositId = $(this).data('depositid'); // Get the data-depositId value

            $('#popupPaymentId').val(depositId);

            $('#addPaymentStatus').modal('show');
        });

        $('.followup_status_update').click(function() {
            var followupId = $(this).data('followupid'); // Get the data-depositId value

            $('#popupfollowupId').val(followupId);

            $('#addFollowupStatus').modal('show');
        });

        pending_payment_select.change(function() {
          var status = $(this).val();

            if (status == 1){
              $('.pendingpaymentfield').show();
            }else{
              $('.pendingpaymentfield').hide();
            }
        });

        withdraw_select.change(function() {
          var status = $(this).val();

            if (status == 1){
              $('.withdrawfield').show();
            }else{
              $('.withdrawfield').hide();
            }
        });

        $('.withdraw_status_update').click(function() {
            var depositId = $(this).data('withdrawid'); // Get the data-depositId value

            $('#popupWithdrawId').val(depositId);

            $('#addWithdrawStatus').modal('show');
        });

        $('.pending_payment_delete').click(function() {
          var depositId = $(this).data('depositid'); // Get the data-depositId value

          $('#popuppendingpaymentId').val(depositId);

          $('#addPendingpaymentStatus').modal('show');
      });


    },


};


