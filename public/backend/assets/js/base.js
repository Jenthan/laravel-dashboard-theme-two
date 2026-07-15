/**
 * AdminLTE Demo Menu
 * ------------------
 * You should not use this file in production.
 * This file is for demo purposes only.
 */
(function ($) {
    'use strict';

    var $sidebar = $('.control-sidebar');
    var $container = $('<div />', {
        class: 'p-3'
    });

    $sidebar.append($container);

    var navbar_dark_skins = [
        'bg-primary',
        'bg-info',
        'bg-success',
        'bg-danger'
    ];

    var navbar_light_skins = [
        'bg-warning',
        'bg-white',
        'bg-gray-light'
    ];

    $container.append(
        '<h5>Customize AdminLTE</h5><hr class="mb-2"/>' +
        '<h6>Navbar Variants</h6>'
    );

    var $navbar_variants = $('<div />', {
        'class': 'd-flex'
    });

    var navbar_all_colors = navbar_dark_skins.concat(navbar_light_skins);

    var $navbar_variants_colors = createSkinBlock(navbar_all_colors, function () {
        var color = $(this).data('color');
        console.log('Adding ' + color);
        var $main_header = $('.main-header');

        $main_header.removeClass('navbar-dark navbar-light');
        navbar_all_colors.forEach(function (clr) {
            $main_header.removeClass(clr);
        });

        if (navbar_dark_skins.includes(color)) {
            $main_header.addClass('navbar-dark');
            console.log('AND navbar-dark');
        } else {
            console.log('AND navbar-light');
            $main_header.addClass('navbar-light');
        }

        $main_header.addClass(color);
    });

    $navbar_variants.append($navbar_variants_colors);
    $container.append($navbar_variants);

    var $checkbox_container = $('<div />', {
        'class': 'mb-4'
    });

    var $navbar_border = $('<input />', {
        type: 'checkbox',
        value: 1,
        checked: $('.main-header').hasClass('border-bottom'),
        'class': 'mr-1'
    }).on('click', function () {
        if ($(this).is(':checked')) {
            $('.main-header').addClass('border-bottom');
        } else {
            $('.main-header').removeClass('border-bottom');
        }
    });

    $checkbox_container.append($navbar_border);
    $checkbox_container.append('<span>Navbar border</span>');
    $container.append($checkbox_container);

    var sidebar_colors = [
        'bg-primary',
        'bg-warning',
        'bg-info',
        'bg-danger',
        'bg-success'
    ];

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
    ];

    $container.append('<h6>Dark Sidebar Variants</h6>');
    var $sidebar_variants_dark = $('<div />', {
        'class': 'd-flex'
    });
    $container.append($sidebar_variants_dark);

    $container.append(createSkinBlock(sidebar_colors, function () {
        var color = $(this).data('color');
        var sidebar_class = 'sidebar-dark-' + color.replace('bg-', '');
        var $sidebar = $('.main-sidebar');

        sidebar_skins.forEach(function (skin) {
            $sidebar.removeClass(skin);
        });

        $sidebar.addClass(sidebar_class);
    }));

    $container.append('<h6>Light Sidebar Variants</h6>');
    var $sidebar_variants_light = $('<div />', {
        'class': 'd-flex'
    });
    $container.append($sidebar_variants_light);

    $container.append(createSkinBlock(sidebar_colors, function () {
        var color = $(this).data('color');
        var sidebar_class = 'sidebar-light-' + color.replace('bg-', '');
        var $sidebar = $('.main-sidebar');

        sidebar_skins.forEach(function (skin) {
            $sidebar.removeClass(skin);
        });

        $sidebar.addClass(sidebar_class);
    }));

    var logo_skins = navbar_all_colors;
    $container.append('<h6>Brand Logo Variants</h6>');
    var $logo_variants = $('<div />', {
        'class': 'd-flex'
    });
    $container.append($logo_variants);

    var $clear_btn = $('<a />', {
        href: 'javascript:void(0)'
    }).text('clear').on('click', function () {
        var $logo = $('.brand-link');
        logo_skins.forEach(function (skin) {
            $logo.removeClass(skin);
        });
    });

    $container.append(
        createSkinBlock(logo_skins, function () {
            var color = $(this).data('color');
            var $logo = $('.brand-link');

            logo_skins.forEach(function (skin) {
                $logo.removeClass(skin);
            });

            $logo.addClass(color);
        }).append($clear_btn)
    );

    function createSkinBlock(colors, callback) {
        var $block = $('<div />', {
            'class': 'd-flex flex-wrap mb-3'
        });

        colors.forEach(function (color) {
            var $color = $('<div />', {
                'class': (Array.isArray(color) ? color.join(' ') : color) + ' elevation-2'
            });

            $block.append($color);
            $color.data('color', color);

            $color.css({
                width: '40px',
                height: '20px',
                borderRadius: '25px',
                marginRight: 10,
                marginBottom: 10,
                opacity: 0.8,
                cursor: 'pointer'
            });

            $color.hover(function () {
                $(this).css({ opacity: 1 }).removeClass('elevation-2').addClass('elevation-4');
            }, function () {
                $(this).css({ opacity: 0.8 }).removeClass('elevation-4').addClass('elevation-2');
            });

            if (callback) {
                $color.on('click', callback);
            }
        });

        return $block;
    }

    $('[type="password"]').togglepassword('btn');

})(jQuery);


function readURL(input) {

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

function readURLupdated(input, previewImgSelector) {
    console.log('abc');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            // Set the preview image source
            $(previewImgSelector).attr('src', e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}

$(document).ready(function(){
    $('.select-search').select2();

      $(document).on('click','.recordDelete', function(){
        var url = $(this).data('url');
        $('#myModal').find('form').attr('action',url);
        $('#myModal').modal('show');
      });

        $(document).on('click','.DeleteDismiss', function(){
            $('#myModal').modal('hide');
            $('#myModalBulkDelete').modal('hide');
          $('#myModalBulkapprove').modal('hide');
        });

        if (!dashboard.getViewName() && !dashboard.getModelName()){
            dashboard.RegisterHomepageDataDisplayFunction();
        }

      if (dashboard.getViewName() == 'List' ){
        let container = dashboard.getListViewContainer();
        dashboard.registerListMassSelectAll(container);
        dashboard.registerListRecordCheckBoxClick(container);
        dashboard.RegiaterMassDeleteFunction(container)
      }

      if(dashboard.getModelName() === 'Client' && dashboard.getViewName() === 'Edit'){
         dashboard.RegisterimagePdfselect();
         dashboard.RegisterEmployeementstatusSelect();
      }

    if(dashboard.getModelName() === 'Client' && dashboard.getViewName() === 'Profile'){
        dashboard.RegisterimagePdfselect();
        dashboard.RegisterEmployeementstatusSelect();
    }

    if(dashboard.getModelName() === 'Deposit' && dashboard.getViewName() === 'Edit'){
        dashboard.RegisterselectLoginIdchange();
    }

    if(dashboard.getModelName() === 'Withdraw' && dashboard.getViewName() === 'Edit'){
        dashboard.RegisterselectLoginIdchangeWithdraw();
    }

    if(dashboard.getModelName() === 'Commonsetting' && dashboard.getViewName() === 'List'){
        dashboard.RegisterimagePreview();
    }

    // if(dashboard.getModelName() === 'Client' && dashboard.getViewName() === 'Show'){
    //     dashboard.RegisterDashboardpasswordChange();
    // }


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
    hideMassApproveIcon: function(container){
      container.find('.recordMassApprove').hide();
    },
    showMassApproveIcon: function(container){
      container.find('.recordMassApprove').show();
    },

    registerListRecordCheckBoxClick: function(container){
      let thisInstance = this;
      container.on('click', '.selectRecords', function () {
        if ($(this).prop('checked')) {
          thisInstance.showMassDeletedIcon(container);
          thisInstance.showMassApproveIcon(container);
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
            thisInstance.showMassApproveIcon(container);
          }else{
            thisInstance.hideMassDeleteIcon(container);
            thisInstance.hideMassApproveIcon(container);
          }
        }
      });
    },

    RegiaterMassDeleteFunction:function (container) {
      let thisInstance = this;
      let delatedRecoardArray = [];
      container.on('click', '.recordMassDelete', function () {
        delatedRecoardArray = [];
        $.each(container.find(".selectRecords"), function (index, element) {
          if ($(element).prop('checked')) {
            //  console.log('index',index,'element',element);
            let dataId = $(element).data('id');
            delatedRecoardArray.push(dataId);
          }
        });

        $('.massDelete').val(delatedRecoardArray);

        $('#myModalBulkDelete').modal('show');

       // $('#myModal2').modal('show');



      });

      container.on('click', '.recordMassApprove', function () {
        delatedRecoardArray = [];
        $.each(container.find(".selectRecords"), function (index, element) {
          if ($(element).prop('checked')) {
            //  console.log('index',index,'element',element);
            let dataId = $(element).data('id');
            delatedRecoardArray.push(dataId);
          }
        });

        $('.massApprove').val(delatedRecoardArray);
        var activeFieldValue = $('.recordMassApprove').attr('data-activeField');

         $('.updatedField').val(activeFieldValue);

        $('#myModalBulkapprove').modal('show');

        // $('#myModal2').modal('show');



      });


    },


    
    RegisterimagePdfselect:function (container) {
        $('.select-file').on('change', function () {
            const fileInput = $(this);
            const file = this.files[0];
            const previewContainer = fileInput.siblings('.file-preview');
            const fileType = file ? file.type : '';

            // Accepted file types
            const acceptedTypes = ["image/jpeg", "image/jpg", "image/png", "application/pdf"];

            // Check if file type is accepted
            if (file && acceptedTypes.includes(fileType)) {
                if (fileType.includes("image")) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewContainer.html(`<img src="${e.target.result}" class="img-fluid" alt="Selected Image">`);
                    };
                    reader.readAsDataURL(file);
                } else if (fileType === "application/pdf") {
                    previewContainer.html(`<embed src="${URL.createObjectURL(file)}" type="application/pdf" class="pdf-preview" width="100%" height="200px">`);
                }
            } else if (file) {
                // If file type is not supported, show an alert and retain the previous file and preview
                alert("Please select a valid file type (.jpg, .jpeg, .png, .pdf).");
                // Revert file input to previous file
                fileInput.val('');
            }
        });

    },

    RegisterEmployeementstatusSelect:function (container) {

      var empValue = $('#employment_status').val();


        if (empValue === 'Unemployed' || empValue === 'student') {
            $('.emp_status').hide();
        } else {
            $('.emp_status').show();
        }

        $('#employment_status').on('change', function () {
            const status = $(this).val();

            if (status === 'Unemployed' || status === 'student') {
                $('.emp_status').hide();
            } else {
                $('.emp_status').show();
            }
        });


    },

    //
    RegisterDashboardpasswordChange: function (container) {
        $('#passwordResetForm').on('submit', function (e) {
            e.preventDefault();

            let isValid = true;
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;
            const newPassword = $('#newPassword').val();
            const confirmPassword = $('#confirmPassword').val();

            // Validate new password
            if (!passwordRegex.test(newPassword)) {
                $('#newPassword').addClass('is-invalid');
                $('#newPassword').next('.invalid-feedback').text(
                    "Password must be at least 8 characters, contain one uppercase letter, one lowercase letter, and one number."
                ).show();
                isValid = false;
            } else {
                $('#newPassword').removeClass('is-invalid').addClass('is-valid');
                $('#newPassword').next('.invalid-feedback').hide();
            }

            // Validate password confirmation
            if (newPassword !== confirmPassword) {
                $('#confirmPassword').addClass('is-invalid');
                $('#confirmPassword').next('.invalid-feedback').text("Passwords do not match.").show();
                isValid = false;
            } else {
                $('#confirmPassword').removeClass('is-invalid').addClass('is-valid');
                $('#confirmPassword').next('.invalid-feedback').hide();
            }

            // Submit form if valid
            if (isValid) {
                alert("Form submitted successfully!");
                // Perform your form submission action here, e.g., AJAX call
            }
        });

        // Remove validation classes and hide error messages on input change
        $('#newPassword, #confirmPassword').on('input', function () {
            $(this).removeClass('is-invalid is-valid');
            $(this).next('.invalid-feedback').hide();
        });
    },

    RegisterselectLoginIdchange: function () {

        $('#login_id').on('change', function () {
            const id = $(this).text();
            $('#reference_number').val('');
            const url = 'Account/getLoginIdAccount/'+id ;

            $.ajax({
                url: url, // Append `id` as a query parameter
                type: 'GET', // HTTP method
                success: function (response) {

                    if (response.status === 'success') {
                        // Handle success

                        $('#reference_number').val(response.data.reference_number);
                        // Set initial value dynamically

                        const initialValue = { id: response.data.client_id, text: response.data.client_name }; // Replace with your actual ID and text
                        const option = new Option(initialValue.text, initialValue.id, true, true);
                        $('#client_id').append(option).trigger('change');
                        $("#client_id").select2({
                            minimumResultsForSearch: Infinity
                        });

                    } else {
                        $('#reference_number').val('');

                    }
                },
                error: function (xhr, status, error) {
                    $('#reference_number').val('');
                }
            });
        });

        var edit_id = $('.id').val();

        if(edit_id){
            const url_2 = 'Deposit/getdepositData/'+edit_id ;
            $.ajax({
                url: url_2, // Append `id` as a query parameter
                type: 'GET', // HTTP method
                success: function (response) {
                    console.log('response',response)
                    if (response.status === 'success') {
                        //Handle success

                        const initialValue = { id: response.data.login_id, text: response.data.login_id }; // Replace with your actual ID and text
                        const option = new Option(initialValue.text, initialValue.id, true, true);
                        $('#login_id').append(option).trigger('change');
                        $("#login_id").select2({
                            minimumResultsForSearch: Infinity
                        });

                   }else{
                        $("#login_id").select2({
                            minimumResultsForSearch: Infinity
                        });
                    }
                },
                error: function (xhr, status, error) {
                   console.log('abc');
                    $("#login_id").select2({
                        minimumResultsForSearch: Infinity
                    });
                }
            });
        }


    },

    RegisterselectLoginIdchangeWithdraw: function () {

        $('#login_id').on('change', function () {
            const id = $(this).val();
            $('#reference_number').val('');
            const url = 'Account/getLoginIdAccount/'+id ;

            $.ajax({
                url: url, // Append `id` as a query parameter
                type: 'GET', // HTTP method
                success: function (response) {

                    if (response.status === 'success') {

                        // Handle success
                        $('#reference_number').val(response.data.reference_number);
                        $('#account_balance').val(response.data.balance);
                    } else {
                        $('#account_balance').val(0);
                        $('#reference_number').val('');

                    }
                },
                error: function (xhr, status, error) {
                    $('#account_balance').val(0);
                    $('#reference_number').val('');
                }
            });
        });

        $('#amount').on('input', function () {
            // Get the account balance value
            const accountBalance = parseFloat($('#account_balance').val());

            // Get the withdrawal amount value
            const withdrawalAmount = parseFloat($(this).val());

            if(!accountBalance){
                alert('Please Select Login Id');
                $(this).val('');
            }

            // Validate the withdrawal amount
            if (withdrawalAmount > accountBalance) {
                alert('Withdrawal amount cannot exceed the account balance!');
                $(this).val(''); // Clear the input field
            }
        });

    },

    RegisterHomepageDataDisplayFunction: function () {


        function RegisterHomepageDataDisplayFunction() {
            let url = '/HomepageData';

            let Client_Data = [];
            let Account_Data = [];
            let revenue_Data = [];
            $.ajax({
                url: url, // Append `id` as a query parameter
                type: 'GET', // HTTP method
                success: function (response) {
                    if (response.status === 'success') {
                        Client_Data = response.clientData;
                        Account_Data = response.accountData;
                        revenue_Data = response.revenue;
                        ApexColumChart(Client_Data); // Call the ApexChart function and pass the data
                        createBarChart(Account_Data);
                        renderAreaChart(revenue_Data);
                    }
                },
                error: function (xhr, status, error) {
                    console.log('ajax error');
                }
            });
        }

        // Function to render Apex Column Chart
        function ApexColumChart(datas) {

            const seriesData = [
                {
                    name: 'Total Active Clients',
                    data: datas.map(item => item.total_clients),
                },
                {
                    name: 'Active Clients with Accounts',
                    data: datas.map(item => item.clients_with_accounts),
                }
            ];

            var options = {
                chart: {
                    height: 350,
                    type: 'bar',
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '45%',
                        endingShape: 'rounded'
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                series:seriesData,
                colors: ['#0f9cf3', '#1cbb8c', '#fcb92c'],
                xaxis: {
                    categories: datas.map(item => item.month),
                },
                yaxis: {
                    title: {
                        text: 'Count'
                    }
                },
                grid: {
                    borderColor: '#f1f1f1',
                    padding: {
                        bottom: 10
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function (e) {
                            return  e + " count";
                        }
                    }
                },
                legend: {
                    offsetY: 7
                }
            };

            var chart = new ApexCharts(document.querySelector('#client_state_chart'), options);
            chart.render();
        }

        function createBarChart(datas) {

            var isbarchart = document.getElementById("liveAccount");
            isbarchart.setAttribute("width", isbarchart.parentElement.offsetWidth);

            var barChart = new Chart(isbarchart, {
                type: "bar",
                data: {
                    labels: datas.map(item => item.month),
                    datasets: [{
                        label: "Active Live Account Analytics",
                        backgroundColor: "rgba(28, 187, 140, 0.8)",
                        borderColor: "rgba(28, 187, 140, 0.8)",
                        borderWidth: 1,
                        categoryPercentage: 0.4,
                        hoverBackgroundColor: "rgba(28, 187, 140, 0.9)",
                        hoverBorderColor: "rgba(28, 187, 140, 0.9)",
                        data: datas.map(item => item.total_accepted_accounts)
                    }]
                }
            });
        }

        // Function to render the Area Chart
        function renderAreaChart(datas) {

            const seriesData = [
                {
                    name: 'Accepted Deposit',
                    data: datas.map(item => item.total_amount_k),
                },
                {
                    name: 'Accepted Withdraw',
                    data: datas.map(item => item.total_withdraw_k),
                }
            ];

            var options = {
                series:seriesData,
                chart: {
                    toolbar: { show: false },
                    height: 350,
                    type: "area"
                },
                dataLabels: { enabled: false },
                yaxis: {
                    labels: {
                        formatter: function (e) { return e + "k"; }
                    },
                    tickAmount: 4,
                    min: 0,
                    max: 400
                },
                stroke: { curve: "smooth", width: 2 },
                grid: {
                    show: true,
                    borderColor: "#90A4AE",
                    strokeDashArray: 0,
                    position: "back",
                    xaxis: { lines: { show: true } },
                    yaxis: { lines: { show: true } },
                    row: { colors: undefined, opacity: 0.8 },
                    column: { colors: undefined, opacity: 0.8 },
                    padding: { top: 10, right: 0, bottom: 10, left: 10 }
                },
                legend: { show: false },
                colors: ["#0f9cf3", "#6fd088"],
                labels: datas.map(item => item.month_year)
            };

            var chart = new ApexCharts(document.querySelector("#revenue"), options);
            chart.render();
        }

        // Make sure to call the RegisterHomepageDataDisplayFunction somewhere in your code, for example:
        RegisterHomepageDataDisplayFunction();

    },

    RegisterimagePreview: function () {  
        // Bind change event to the favicon file input
        $('input[formcontrolname="favicon"]').change(function () {
            readURLupdated(this, 'label[for="favicon"] + .custom-file + div img');
        });

        // Bind change event to the logo file input
        $('input[formcontrolname="logo"]').change(function () {
            readURLupdated(this, 'label[for="logo"] + .custom-file + div img');
        });
    },

};


