$(function() {
    NextPost.General();
    NextPost.ContextMenu();
    NextPost.LoadMore();
    NextPost.Modals();
    NextPost.Pagination();
    NextPost.InputMask();
    NextPost.DatePicker();
    NextPost.Combobox();
});


/**
 * NextPost Namespace
 */
var NextPost = {};

    /**
     * General
     */
    NextPost.General = function()
    {
        $("#topbar .nav-toggler").on("click", function() {
            if ($("body").hasClass("mininav")) {
                $("body").removeClass("mininav");
                document.cookie = "mininav=true; expires=Thu, 01 Jan 1970 00:00:00 UTC;";
            } else {
                $("body").addClass("mininav");
                document.cookie = "mininav=true";
            }

            $('body').toggleClass("mobile-menu-open")
        });

        $("body").on("input focus", ":input", function() {
            $(this).removeClass("error");
        });


        $("body").on("click", ".select2", function() {
            $(this).removeClass("error");
        });
    }


    /**
     * Context Menu
     */
    NextPost.ContextMenu = function()
    {
        $("body").on("click", ".context-menu-wrapper", function(event){
            var menu = $(this).find(".context-menu");

            $(".context-menu").not(menu).removeClass('active');
            menu.toggleClass("active");
            event.stopPropagation();
        });

        $(window).on("click", function() {
            $(".context-menu.active").removeClass("active");
        });

        $("body").on("click", ".context-menu", function(event) {
            event.stopPropagation();
        })
    }


    /**
     * Load More
     */
    NextPost.LoadMore = function()
    {
        $("body").on("click", ".load-more a", function(){
            var _this = $(this).parents(".load-more");
            if(!_this.hasClass("on-progress")){
                var id = _this.data("load-more-id");

                _this.addClass("on-progress");

                $.ajax({
                    url: _this.find("a").attr("href"),
                    dataType: 'html',
                    error: function(){
                        _this.fadeOut(200);
                    },
                    success: function(Response){
                        resp = $(Response);

                        if(resp.find(".load-more-content[data-load-more-id='"+id+"']").length > 0){
                            if (_this.data("where") == "before") {
                                resp.find(".load-more-content[data-load-more-id='"+id+"']").each(function(){
                                    var obj = $(this);
                                        obj.hide();
                                    _this.before(obj);
                                    obj.fadeIn(1000);
                                })
                            } else {
                                var contentWrapper = $(".load-more-content[data-load-more-id='"+id+"']");
                                contentWrapper.append(resp.find(".load-more-content[data-load-more-id='"+id+"']").html());
                            }
                        }

                        if(resp.find(".load-more[data-load-more-id='"+id+"']").length == 1){
                            _this.find("a").attr("href", resp.find(".load-more[data-load-more-id='"+id+"'] a").attr("href"));
                            _this.removeClass('on-progress');
                        }else{
                            _this.hide();
                        }
                    }
                });
            }

            return false;
        })
    }


    /**
     * Modal
     */
    NextPost.Modals = function()
    {
        $(".close-modal").on("click", function(){
            if(!$(this).parents(".modal").hasClass('noclose')){
                $(this).parents(".modal").addClass('none');

                $("body").css({
                    "overflow" : "",
                    "padding-right": ""
                });

                $(".modal").css({
                    "overflow-y" : ""
                });
            }
        });


        $("body").on("click", ".open-modal", function(){
            var modal = $($(this).data("modal"));
            
            modal.removeClass('none');

            if($("body").outerHeight() > $(window).height()){
                modal.css("overflow-y","scroll");

                $("body").css({
                    "overflow" : "hidden",
                    "padding-right": scrollbarWidth() + "px"
                });
            }
            return false;
        });
    }


    /**
     * Pagination
     */
    NextPost.Pagination = function()
    {
        $(".pagination .pages").pagination({
            edges: 1,
            cssStyle: '',
            selectOnClick: false
        });
    }


    /**
     * Input masks
     */
    NextPost.InputMask = function()
    {
        $(".inputmask").inputmask({
            showMaskOnFocus: false,
            showMaskOnHover: false
        });
    }


    /**
     * Combobox
     */
    NextPost.Combobox = function()
    {
        $(".combobox").select2({})
    }


    /**
     * Date time pickers
     */
    NextPost.DatePicker = function()
    {
        $(".datepicker").datepicker({
            language: $("html").attr("lang"),
            dateFormat: "yyyy-mm-dd",
            autoClose: true,
            timepicker: true,
            timeFormat: "hh:ii",
            toggleSelected: false
        });
    }


    /**
     * Confirm
     */
    NextPost.Confirm = function(confirmcallback,  cancelcallback, title = "Are you sure?", content = "It is not possible to get back removed data!")
    {
        $.confirm({
            title: title,
            content: content,
            theme: 'supervan',
            animation: 'opacity',
            closeAnimation: 'opacity',
            buttons: {
                confirm: {
                    text: "Confirm",
                    btnClass: "small oval blue button ml-5 mr-5",
                    keys: ['enter'],
                    action: typeof confirmcallback !== 'undefined' && confirmcallback ? confirmcallback : function(){}
                },
                cancel: {
                    text: "Cancel",
                    btnClass: "small oval grey button ml-5 mr-5",
                    keys: ['esc'],
                    action: typeof cancelcallback !== 'undefined' && cancelcallback ? cancelcallback : function(){}
                },
            }
        });
    }


    /**
     * Alert
     */
    NextPost.Alert = function(title = "Error", content = "An error occured! Please try again later!", callback)
    {
        $.alert({
            title: title,
            content: content,
            theme: 'supervan',
            animation: 'opacity',
            closeAnimation: 'opacity',
            buttons: {
                confirm: {
                    text: "Close",
                    btnClass: "small oval blue button ml-5 mr-5",
                    keys: ['enter'],
                    action: typeof callback !== 'undefined' && callback ? callback : function(){}
                },
            }
        });
    }








    /**
     * Accounts
     */
    NextPost.Accounts = function()
    {
        NextPost.AddAccount();

        var wrapper = $("#accounts");
        wrapper.on("click", "a.delete-account", function() {
            var item = $(this).parents(".item");
            var id = $(this).data("id");
            var url = $(this).data("url");

            NextPost.Confirm(function(){
                $.ajax({
                    url: url,
                    type: 'POST',
                    dataType: 'jsonp',
                    data: {
                        action: "remove",
                        id: id
                    }
                });

                item.fadeOut(500, function() {
                    item.remove();
                });
            })
        });
    }


    /**
     * Add new account
     */
    NextPost.AddAccount = function()
    {   
        var form = $(".new-account-form"),
            modal = form.parents(".modal");

        form.on("submit", function(){
            var submitable = true;
            $(".result", form).text("");

            $(":input.required", form).each(function(){
                if (!$(this).val()) {
                    $(this).addClass("error");
                    submitable = false;
                }
            });

            if (submitable) {
                modal.addClass("no-close");
                $("body").addClass("on-progress");

                $.ajax({
                    url: form.attr("action"),
                    type: 'POST',
                    dataType: 'jsonp',
                    data: {
                        action : "new",
                        username: $(":input[name='username']", form).val(),
                        password: $(":input[name='password']", form).val()
                    },
                    error: function() {
                        modal.removeClass("no-close");
                        $("body").removeClass("on-progress");

                        $(".form-result", form).html("<div class='error'>"+resp.msg+"</div>");
                    },

                    success: function(resp) {
                        if (resp.result != 1) {
                            modal.removeClass("no-close");
                            $("body").removeClass("on-progress");
                            $(".form-result", form).html("<div class='error'>"+resp.msg+"</div>");
                        } else {
                            window.location.reload();
                        }
                    }
                });
            }

            return false;
        });
    }


    /**
     * Payment Settings
     */
    NextPost.PaymentSettings = function()
    {   
        var form = $("#payment-settings form");

        $(":input.required", form).on("input focus", function() {
            $(this).removeClass("error");
        })

        form.on("submit", function() {
            var submitable = true;

            $(":input.required", form).each(function() {
                if (!$(this).val()) {
                    $(this).addClass("error");
                    submitable = false;
                }
            })


            if (!isValidEmail($(":input[name='paypal-email']", form).val())) {
                $(":input[name='paypal-email']", form).addClass("error");
                submitable = false;
            }

            if (submitable) {
                $("body").addClass("on-progress");
            } else {
                return false;
            }
        });
    }


    /**
     * Packages
     */
    NextPost.Packages = function()
    {
        $("table a.remove-btn").on("click", function() {
            var btn = $(this);

            NextPost.Confirm(function() {
                $.ajax({
                    url: btn.data("url"),
                    type: 'POST',
                    dataType: 'jsonp',
                    data: {
                        action: "remove",
                        id: btn.data("id")
                    },
                });
                
                btn.parents("tr").fadeOut('500', function() {
                    btn.parents("tr").remove()
                });
            })
        });
    }


    /**
     * Package
     */
    NextPost.Package = function()
    {
        var form = $(".package-form");

        $(":input.unlimiter", form).on("change", function() {
            var inp = $(":input[name='"+$(this).data("input")+"']", form);
            if ($(this).is(":checked")) {
                inp.val(" ").prop("disabled", true);
            } else {
                inp.val("0").prop("disabled", false);
            }
        });

        form.on("submit", function() {
            var submitable = true;
            if (!$(":input[name='title']", form).val()) {
                $(":input[name='title']", form).addClass("error");
                submitable = false;
            }

            if (!$(":input[name='price']", form).val()) {
                $(":input[name='price']", form).addClass("error");
                submitable = false;
            }

            if (!$(":input[name='size-unlimited']", form).is(":checked") && !$(":input[name='size']", form).val()) {
                $(":input[name='size']", form).addClass("error");
                submitable = false;
            }

            if (!$(":input[name='accounts-unlimited']", form).is(":checked") && !$(":input[name='accounts']", form).val()) {
                $(":input[name='accounts']", form).addClass("error");
                submitable = false;
            }


            if (!submitable) {
                return false;
            }
        })
    }


    /**
     * Users
     */
    NextPost.Users = function()
    {
        $("table a.remove-btn").on("click", function() {
            var btn = $(this);

            NextPost.Confirm(function() {
                $.ajax({
                    url: btn.data("url"),
                    type: 'POST',
                    dataType: 'jsonp',
                    data: {
                        action: "remove",
                        id: btn.data("id")
                    },
                });
                
                btn.parents("tr").fadeOut('500', function() {
                    btn.parents("tr").remove()
                });
            })
        });
    }


    /**
     * User
     */
    NextPost.User = function()
    {
        var form = $("#user form");

        form.on("submit", function() {
            var submitable = true;
            $(":input.required", form).each(function() {
                if (!$(this).val()) {
                    $(this).addClass("error");
                    submitable = false;
                }
            });

            if (!isValidEmail($(":input[name='email']", form).val())) {
                $(":input[name='email']", form).addClass("error");
                submitable = false;
            }

            if (!submitable) {
                return false;    
            }
        })
    }


    /**
     * Post
     */
    NextPost.Post = function()
    {   
        var page = $("#post"),
            form = $("form", page),
            wrapper = $(".wrapper", page),
            controls = $(".controls", wrapper),
            minipreview = $(".mini-preview", controls),
            preview = $(".preview", page),
            caption = false,
            caption_preview = $(".caption", preview),
            caption_preview_placeholder = $(".placeholder", preview);

        // File Manager
        NextPost.FileManager();

        // Emoji
        $(".caption.input", controls).parent().removeClass("none");
        var emoji = $(".caption.input", controls).emojioneArea({
            saveEmojisAs      : "shortname", // unicode | shortname | image
            imageType         : "svg", // Default image type used by internal CDN
            pickerPosition: 'bottom'
        });

        // Caption input filter
        emoji[0].emojioneArea.on("drop", function(obj, event) {
            if (!caption) {
                caption = $(".emojionearea.caption .emojionearea-editor", controls);
            }
            event.preventDefault();
        });
        
        // Caption live preview
        emoji[0].emojioneArea.on("paste keyup input emojibtn.click", function() {
            if (!caption) {
                caption = $(".emojionearea.caption .emojionearea-editor", controls);
            }
            caption_preview.html(caption.html()); // Converts images to shortnames and filtes all htmls
            caption_preview.linky({
                mentions: true,
                hashtags: true,
                urls: false,
                linkTo:"instagram"
            });

            if (caption.html() && (caption.text() || emoji[0].emojioneArea.getText())) {
                caption_preview_placeholder.stop(true, true).hide();
                caption_preview.stop(true, true).fadeIn(1000);
            } else {
                caption_preview.stop(true, true).hide();
                caption_preview_placeholder.stop(true, true).fadeIn(1000);
            }
        });

        // initialize caption preview
        caption_preview.linky({
            mentions: true,
            hashtags: true,
            urls: false,
            linkTo:"instagram"
        });


        // Set section dates
        $(".section", wrapper).each(function(index){
            var _this = $(this);
            var now = moment($(":input[name='schedule-date']", controls).data("date"));
            var d = now.add($(".header", _this).data("diff"), "days");
            $(".header", _this).data("date", d.format("YYYY-MM-DD HH:mm"));

            if (index > 1){
                $(".header .title", _this).text(d.format("MMMM Do, dddd"))
            }
        });
        var datepicker = $(":input[name='schedule-date']", controls).data('datepicker');
            datepicker.update({
                'minDate': new Date(),
                'date': new Date()
            })
        $(":input[name='schedule-date']", controls).val($(".section.active .header", wrapper).data("date"))

        // Change section and post type
        page.on("click", ".posttype a", function(){
            var _this = $(this),
                _section = _this.parents(".section");

            if (!_this.hasClass("active")) {
                $(":input[name='type']", page).val(_this.data("type"));

                _this.data("type") == "story" ? preview.addClass("mode-story") : preview.removeClass("mode-story")

                wrapper.find(".posttype a").addClass('grey').removeClass('active');
                _this.removeClass('grey').addClass("active");

                if (!_section.hasClass('active')) {
                    $(".section", wrapper).removeClass("active");
                    _section.addClass('active');
                    controls.appendTo(_section);
                    $(":input[name='schedule-date']", controls).val($(".header", _section).data("date"));
                }
            }
        });


        // Toggle schedule date
        $(":input[name='schedule']", controls).on("change", function() {
            if ($(this).is(":checked")) {
                $(":input[name='schedule-date']", controls).prop("disabled", false);
                $(".submit[data-action='post']", controls).addClass("none").removeClass("fluid");
                $(".submit[data-action='schedule']", controls).removeClass("none").addClass('fluid');
            } else {
                $(":input[name='schedule-date']", controls).prop("disabled", true);
                $(".submit[data-action='post']", controls).removeClass("none").addClass('fluid');
                $(".submit[data-action='schedule']", controls).addClass("none").removeClass("fluid");
            }
        }).trigger("change");


        // Accounts field icon toggle
        $(":input[name='accounts']", controls).on("change", function(){
            var _this = $(this),
                v = $(this).val();

            if (v.length > 0) {
                _this.removeClass("leftpad")
                _this.parent().find(".field-icon").stop(true, true).hide();
            } else {
                _this.addClass("leftpad")
                _this.parent().find(".field-icon").stop(true, true).fadeIn(1000);
            }
        });


        // Media URL
        var contentTypeCheckTimer = 0;
        $(":input[name='media-url']", controls).on("input", function() {
            var _this = $(this),
                contentType,
                jc = false;

            _this.data("valid", true);
            clearTimeout(contentTypeCheckTimer);

            if ($.trim(_this.val())) {
                if (isValidUrl(_this.val())) {
                    contentTypeCheckTimer = setTimeout(function(){
                        preview.addClass("on-progress");
                        minipreview.addClass("on-progress");

                        $(".preview-video", page)
                            .addClass("none")
                            .css({"width" : "", "height" : ""});
                        $(".preview-img", page)
                            .addClass("none")
                            .css("background-image", "");

                        $.ajax({
                            url: $.trim(_this.val()).indexOf(form.data("domain")) >= 0 
                                 ? $.trim(_this.val())
                                 : form.data("headers") + "?url=" + encodeURIComponent($.trim(_this.val())),
                            type: 'GET',
                            success:function(res, status, xhr){
                                preview.removeClass("on-progress");
                                minipreview.removeClass("on-progress");

                                if (_this.val().indexOf(form.data("domain")) >= 0) {
                                    contentType = xhr.getResponseHeader('Content-Type');
                                } else {
                                    res = JSON.parse(res);
                                    if (res.result == 1) {
                                        contentType = res.headers["Content-Type"];
                                    }
                                }

                                if (["image/jpeg", "image/png"].indexOf(contentType) >= 0) {
                                    $(".preview-video", page)
                                        .addClass("none")
                                        .css({"width" : "100%", "height" : "auto"});
                                    $(".preview-img", page)
                                        .removeClass("none")
                                        .css("background-image", "url('"+_this.val()+"')");

                                    if ($(".section.active .posttype a[data-type='video']").hasClass("active")) {
                                        $(".section.active .posttype a[data-type='photo']").trigger("click")
                                    }

                                } else if (["video/mp4"].indexOf(contentType) >= 0) {
                                    preview.addClass("on-progress");
                                    minipreview.addClass("on-progress");

                                    if (!$(".section.active .posttype a[data-type='video']").hasClass("active")) {
                                        $(".section.active .posttype a[data-type='video']").trigger("click")
                                    }

                                    $(".preview-img", page).addClass("none").css("background-image","");
                                    $(".preview-video", page)
                                        .removeClass("none")
                                        .attr("src", _this.val());

                                    $(".preview-video", page).on("loadedmetadata", function() {
                                        preview.removeClass("on-progress");
                                        minipreview.removeClass("on-progress");

                                        var w = this.videoWidth;
                                        var h = this.videoHeight;

                                        if (w >= h) {
                                            $(".preview-video", page).css({
                                                "height" : "100%",
                                                "width" : "auto"
                                            });
                                        } else {
                                            $(".preview-video", page).css({
                                                "width" : "100%",
                                                "height" : "auto"
                                            });
                                        }
                                    })
                                } else {
                                    _this.data("valid", false);
                                    _this.addClass('error');
                                }
                            }
                        });
                    }, 500);
                } else {
                    _this.data("valid", false);
                }
            }
        }).trigger("input");


        $(".submit", controls).on("click", function() {
            var _this = $(this),
                data = {},
                submitable = true,
                title_required = true;

            $(".error", form).removeClass("error");

            data.action = _this.data("action");
            data.type = $(":input[name='type']", form).val();
            data.caption = emoji[0].emojioneArea.getText();
            data.media_url = $(":input[name='media-url']", controls).val();
            data.accounts = $(":input[name='accounts']", controls).val();
            data.is_scheduled = $(":input[name='schedule']", controls).is(":checked") ? 1 : 0;
            data.schedule_date = $(":input[name='schedule']", controls).is(":checked") 
                               ? $(":input[name='schedule-date']", controls).val() : 0;

            if (["post", "schedule"].indexOf(_this.data("action")) >= 0) {
                if (!$(":input[name='media-url']", controls).val() || !$(":input[name='media-url']", controls).data("valid")) {
                    $(":input[name='media-url']", controls).addClass('error');
                    submitable = false;
                }

                if ($(":input[name='accounts']", controls).val().length < 1) {
                    $(":input[name='accounts']", controls).next(".select2").addClass('error');
                    submitable = false;
                }

                if (["post"].indexOf(_this.data("action")) >= 0) {
                    title_required = false;
                }
            } else if (["save"].indexOf(_this.data("action")) >= 0) { 
                // Do nothing here
                // Title will be asked before sending data
            }


            if (submitable) {
                if (title_required) {
                    NextPost.Confirm(
                        function () {
                            $(":input[name='title']", form).val(this.$content.find(':input[name="post-title"]').val())

                            if(!this.$content.find(':input[name="post-title"]').val()){
                                this.$content.find(':input[name="post-title"]').addClass('error').trigger("focus");
                                return false;
                            } else {
                                data.title = this.$content.find(':input[name="post-title"]').val();
                                doPost(data);
                            }
                        },

                        null, 
                        'Name the post',
                        '<div style="max-width:400px; margin:0 auto">'+
                            '<div class="faded-text">Please write and confirm the title of post!</div>'+
                            '<input type="text" class="input mt-20" name="post-title" value="'+$(":input[name='title']", form).val()+'" />'+
                        '</div>'
                    );
                } else {
                    doPost(data);
                }
            }
        });


        function doPost(data)
        {
            $("body").addClass("on-progress");

            $.ajax({
                url: form.data("url"),
                type: 'POST',
                dataType: 'jsonp',
                data: data,
                error: function() {
                    $("body").removeClass("on-progress");
                    NextPost.Alert();
                },

                success: function(resp) {
                    $("body").removeClass("on-progress");

                    if (typeof resp.result != undefined) {
                        if (resp.result == 1) {
                            NextPost.Alert("Success!", "Your post processed successfully!");
                        } else if (resp.result == 2) {
                            NextPost.Alert(
                                "Success!", 
                                "Your post processed successfully! <br>"+
                                "<div class='faded-text' style='max-width:400px; margin:5px auto 0;'>An error occured while publishing the post to the some of selected Instagram accounts!</div>"
                            );
                        } else {
                            if (typeof resp.msg != undefined) {
                                NextPost.Alert("Error", resp.msg);
                            } else {
                                NextPost.Alert();
                            }
                        }
                    } else {
                        NextPost.Alert();
                    }
                }
            });
        }


        // Dropbox Chooser
        if ($("a.cloud-picker[data-service='dropbox']", controls).length == 1) {
            NextPost.DropboxChooser({
                button: $("a.cloud-picker[data-service='dropbox']", controls),
                input: $(":input[name='media-url']", controls)
            });
        }

        // OneDrive Picker
        if ($("a.cloud-picker[data-service='onedrive']", controls).length == 1) {
            NextPost.OnedrivePicker({
                button: $("a.cloud-picker[data-service='onedrive']", controls),
                input: $(":input[name='media-url']", controls)
            });
        }
    }


    /**
     * File Manager
     */
    NextPost.FileManager = function()
    {
        window.fileManager = {}
            window.fileManager.accpetor = "";
            window.fileManager.type = "input";

        var elf = $("#filemanager").elfinder({
                url: $("#filemanager").data("url"),
                height: $(window).height(),
                width: $(window).width(),
                resizable: false,
                sync: 1000,
                useBrowserHistory: false,
                help : { 
                    view : ['shortcuts'] 
                },
                getfile: {
                    onlyURL  : false,
                    multiple : false,
                    folders  : true,
                    oncomplete : ''
                },
                handlers: {
                    init: function() {
                        $('#filemanager').show();
                        $('#filemanager').elfinder('close');
                        $(".filemanager-close").stop().hide();   
                    }
                },
                getFileCallback : function(obj) {
                    url = obj.url;

                    switch (window.fileManager.type) {
                        case "input":
                            $(window.fileManager.acceptor)
                                .val(url)
                                .trigger('input');
                            break;
                        default:
                            break;
                    }
                    $('#filemanager').elfinder('close');
                    $(".filemanager-close").stop().hide();  
                },
                uiOptions : {
                    toolbar : [
                        ['back', 'forward'],
                        ['netmount'],
                        //['reload'],
                        ['home', 'up'],
                        ['mkdir', 'mkfile', 'upload'],
                        ['open', 'download', 'getfile'],
                        ['info', 'chmod'],
                        ['quicklook'],
                        ['copy', 'cut', 'paste'],
                        ['rm'],
                        ['duplicate', 'rename', 'edit', 'resize'],
                        ['extract', 'archive'],
                        ['search'],
                        ['view', 'sort'],
                        //['help'],
                        ['fullscreen'],
                        {
                            // also displays the text label on the button (true / false)
                            displayTextLabel: false,
                            // Exclude `displayTextLabel` setting UA type
                            labelExcludeUA: ['Mobile'],
                            // auto hide on initial open
                            autoHideUA: ['Mobile']
                        }
                    ],
                }
            }).elfinder("instance");

        $("body").on("click", ".filepicker", function() {
            window.fileManager.acceptor = $(this).data("fm-acceptor");
            window.fileManager.type = $(this).data("fm-type");

            //$("#filemanager").show();
            $("#filemanager").elfinder("open");
            $(".filemanager-close").stop().fadeIn(200);
        })

        $("body").on("click", ".filemanager-close", function(){
            $('#filemanager').elfinder('close');
            $(".filemanager-close").stop().hide();
        });
    }


    /**
     * Dropbox Chooser
     */
    NextPost.DropboxChooser = function(settings)
    {
        var settings = $.extend({
            button: false,
            input: $("<input type='text' />")
        }, settings);

        if (!settings.button) {
            var button = Dropbox.createChooseButton(options);
            $("body").append(button);
            settings.button = button;
        }

        settings.button.on("click", function() {
            Dropbox.choose({
                linkType: "direct",
                multiselect: false,
                extensions: ['.jpg', '.jpeg', '.png', '.mp4'],
                cancel: function() {
                },
                success: function(files) {
                    if (!files[0].isDir) {
                        settings.input
                            .val(files[0].link)
                            .trigger("input");
                    }
                },
            })
        })
    }


    /**
     * Onedrive Picker
     */
    NextPost.OnedrivePicker = function(settings)
    {
        var settings = $.extend({
            button: false,
            input: $("<input type='text' />")
        }, settings);

        if (settings.button) {
            settings.button.on("click", function() {
                OneDrive.open({
                    clientId: settings.button.data("app-id"),
                    action: "download",
                    multiSelect: false,
                    openInNewWindow: true,
                    advanced: {},
                    success: function(files) {
                        settings.input
                            .val(files.value[0]["@microsoft.graph.downloadUrl"])
                            .trigger("input");
                    },
                    cancel: function() { /* cancel handler */ },
                    error: function(e) { /* error handler */ }
                });
            })
        }
    }


    /**
     * Google Drive Picker
     */
    initGooglePicker = function(settings)
    {   
        var btn = $("a.cloud-picker[data-service='google-drive']")
        var settings = {
            button: btn,
            input: $(":input[name='media-url']"),
            apiKey: btn.data("api-key"),
            clientId: btn.data("client-id")
        };


        if (settings.apiKey && settings.clientId && settings.button) {
            var picker = new GooglePicker({
                apiKey: settings.apiKey,
                clientId: settings.clientId.split(".")[0],
                buttonEl: settings.button[0],
                onSelect: function(file) {
                    console.log(file);
                    settings.input.val(file.webContentLink).trigger("input");
                }
            });
        }
    }


    /**
     * Saved Posts
     */
    NextPost.SavedPosts = function()
    {
        $("table a.remove-btn").on("click", function() {
            var btn = $(this);

            NextPost.Confirm(function() {
                $.ajax({
                    url: btn.data("url"),
                    type: 'POST',
                    dataType: 'jsonp',
                    data: {
                        action: "remove",
                        id: btn.data("id")
                    },
                });
                
                btn.parents("tr").fadeOut('500', function() {
                    btn.parents("tr").remove()
                });
            })
        });

        $("table .secondary").linky({
            mentions: true,
            hashtags: true,
            urls: false,
            linkTo:"instagram"
        });
    }


    /**
     * Scheduled Posts
     */
    NextPost.ScheduledPosts = function()
    {
        var wrapper = $("#scheduled-posts");
        wrapper.on("click", "a.delete-post, a.hide-post", function() {
            var item = $(this).parents(".item");
            var id = $(this).data("id");
            var url = $(this).data("url");
            var action = $(this).hasClass('delete-post') ? "remove" : "hide";

            NextPost.Confirm(function(){
                $.ajax({
                    url: url,
                    type: 'POST',
                    dataType: 'jsonp',
                    data: {
                        action: action,
                        id: id
                    }
                });

                item.fadeOut(500, function() {
                    item.remove();
                });
            })
        });
    }  


    /**
     * Statistics
     */
    NextPost.Statistics = function()
    {
        var form = $("form.range-form");
        $("a", form).on("click", function(){
            form.trigger("submit")
        })
    }






/* Functions */

/**
 * Validate Email
 */
function isValidEmail(email) {
    var re = /^([\w-]+(?:\.[\w-]+)*)@((?:[\w-]+\.)*\w[\w-]{0,66})\.([a-z]{2,6}(?:\.[a-z]{2})?)$/i;
    return re.test(email);
}

/**
 * Get scrollbar width
 */
function scrollbarWidth(){
    var scrollDiv = document.createElement("div");
    scrollDiv.className = "scrollbar-measure";
    document.body.appendChild(scrollDiv);
    var w = scrollDiv.offsetWidth - scrollDiv.clientWidth;
    document.body.removeChild(scrollDiv);

    return w;
}


/**
 * Validate URL
 */
function isValidUrl(url) {
    return /^(https?|s?ftp):\/\/(((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:)*@)?(((\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5])\.(\d|[1-9]\d|1\d\d|2[0-4]\d|25[0-5]))|((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?)(:\d*)?)(\/((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)+(\/(([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)*)*)?)?(\?((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|[\uE000-\uF8FF]|\/|\?)*)?(#((([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(%[\da-f]{2})|[!\$&'\(\)\*\+,;=]|:|@)|\/|\?)*)?$/i.test(url);
}