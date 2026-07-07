{*
* 2014 Agence Bondaty and Co
*
* @author    Agence Bondaty and Co <support@bondaty-and-co.fr>
* @copyright 2014 Agence Bondaty and Co
* @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
* Agence Bondaty and Co
*}
{if $page_product == '1'}
<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.8/jquery.min.js"></script>
<script text="javascript">
{literal}
$('#document').ready(function(){
    $('#sendQuest').click(function(){
        var datas = [];
        $('#send_guest_form_content input.texte').each(function(index){
            var o = {};
            o.key = $(this).attr('name');
            o.value = $(this).val();
            if (o.value != '')
                datas.push(o);
        });
        $('#send_guest_form_content textarea').each(function(index){
            var o = {};
            o.key = $(this).attr('name');
            o.value = $(this).val();
            if (o.value != '') 
                datas.push(o);
        });
        $('#send_guest_form_content input:checked').each(function(index){
            var o = {};
            o.key = $(this).attr('name');
            o.value = $(this).val();
            if (o.value != '')
                datas.push(o);
        });
                var names = $('#guest_names').val();
                var questions = $('#guest_questions').val();
                var email = $('#guest_email').val();
                var phone = $('#guest_phone').val();
                var company = $('#guest_company').val();
        if (!names){
            $('#send_error_formproduct').html("{/literal}<div class='alert alert-danger'>{l s='You must put your name' mod='formproduct' js=1}</div>{literal}");
        }
        {/literal}{if $company_obligatory == 1}{literal}
        else if (!company){
            $('#send_error_formproduct').html("{/literal}<div class='alert alert-danger'>{l s='You must put your company name' mod='formproduct' js=1}</div>{literal}");
        }
        {/literal}{/if}{literal}
        else if (!validateEmail(email)) {
            $("#send_error_formproduct").html("{/literal}<div class='alert alert-danger'>{l s='You must put a valid email adress' mod='formproduct' js=1}</div>{literal}");
        }
        {/literal}{if $phone_obligatory == 1}{literal}
        else if (!phone){
            $('#send_error_formproduct').html("{/literal}<div class='alert alert-danger'>{l s='You must put your phone number' mod='formproduct' js=1}</div>{literal}");
        }
        {/literal}{/if}{literal}
        else if (!questions){
            $('#send_error_formproduct').html("{/literal}<div class='alert alert-danger'>{l s='You must put your question' mod='formproduct' js=1}</div>{literal}");
        }
        else if(datas.lenght != ''){
        $.ajax({
                {/literal}url: "{$module_dir|escape:'html':'UTF-8'}formproduct_ajax.php",{literal}
                type: "POST",
                headers: {"cache-control": "no-cache"},
                data: {action: 'questionsOfGuest', 
                secure_key: '{/literal}{$pcf_secure_key|escape:'html':'UTF-8'}{literal}', 
                guest: unescape(JSON.stringify(datas).replace(/\\n/g, '<br />'))},
                {/literal}{literal}
                dataType: "json",
                success: function(result){
                    $('#send-guest-form-body').html("{/literal}<div style='text-align:center;padding:20px;background:green;color:#fff;'><i class='material-icons' style='font-size:150px;'>tag_faces</i><br /><br />{l s='Your request has been sent, we thank you.' mod='formproduct'}<br />{l s='We will contact you as soon as possible.' mod='formproduct'}<br /></div>{literal}");
}
        });}
    });
function validateEmail(email) {
  var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
  return re.test(email);
}}
);
{/literal}
</script>
<div class="send_guest_button clearfix" style="margin:5px 0px 5px 0px;">
 <a class="btn btn-primary pull-xs-left" id="send_guest_button" data-toggle="modal" data-target="#send_guest_form"><span>{l s=' Contact us about this product' mod='formproduct'}</span></a>
</div>
<div class="modal fade" id="send_guest_form" tabindex="-1" role="form" aria-labelledby="send_guest_formLabel">
    <div class="modal-dialog">
            <div class="modal-content" style="max-height:calc(100vh - 30px);min-height:calc(100vh - auto);overflow-y: auto;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">X</span></button>
                    <h4 class="modal-title" id="send_guest_formLabel">{l s='Send a message for this product' mod='formproduct'}</h4>
                </div>
                <div class="modal-body" id="send-guest-form-body">
                        <div class="product">
                            <img src="{$link->getImageLink($pcf_product->link_rewrite|escape:'html':'UTF-8', $pcf_product_cover, 'small_default')}" height="auto" width="auto" alt="{$pcf_product->name|escape:'html':'UTF-8'}" /> <strong>{$pcf_product->name|escape:'html':'UTF-8'}</strong>
                        </div>
                        <div id="send_error_formproduct"></div>
                            <label class="required">* {l s=' All fields required ' mod='formproduct'}</label>
                <div id="send_guest_form_content" name="send_guest_form_content">
                    <section class="form-fields">
                        <div class="form-group row">
                            <label class="col-md-4 form-control-label" for="prod">{l s='Product' mod='formproduct'} <sup class="required">*</sup></label>
                            <div class="col-md-8">
                                <input
                                    class="form-control texte"
                                    id="guest_prod"
                                    name="guest_prod"
                                    type="text"
                                    value="{$product->name|escape:'html':'UTF-8'}"
                                    readonly="readonly">
                            </div>
                        </div>
                                <input 
                                    class="form-control texte"
                                    id="guest_idproduct"
                                    name="guest_idproduct"
                                    type="hidden"
                                    value="{$product->id|escape:'html':'UTF-8'}">
                        <div class="form-group row">
                            <label for="names" class="col-md-4 form-control-label">{l s='Your Name' mod='formproduct'} <sup class="required">*</sup></label>
                            <div class="col-md-8">
                                <input
                                    id="guest_names"
                                    name="guest_names"
                                    type="text"
                                    class="form-control texte"
                                    placeholder=""
                                    data-validate="isName"
                                    aria-describedby="sizing-addon1"
                                    value="{if $logged}{$firstname|escape:'htmlall':'UTF-8'} {$lastname|escape:'htmlall':'UTF-8'}{/if}" {if $logged}
                                    readonly="readonly"{/if}>
                            </div>
                        </div>
                        {if $company_visable == 1}
                        <div class="form-group row">
                            <label for="company" class="col-md-4 form-control-label">{l s='Your Company' mod='formproduct'} {if $company_obligatory == 1}<sup class="required">*</sup>{/if}</label>
                            <div class="col-md-8">
                                <input
                                    id="guest_company"
                                    name="guest_company"
                                    type="text"
                                    class="form-control texte"
                                    placeholder=""
                                    data-validate="isName"
                                    aria-describedby="sizing-addon1">
                            </div>
                        </div>
                        {/if}
                        <div class="form-group row">
                            <label for="email" class="col-md-4 form-control-label">{l s='Your E-mail' mod='formproduct'} <sup class="required">*</sup></label>
                            <div class="col-md-8">
                                <input
                                    id="guest_email"
                                    name="guest_email"
                                    type="text"
                                    class="form-control texte"
                                    placeholder=""
                                    data-validate="isEmail"
                                    aria-describedby="sizing-addon1"
                                    assign var ="test"
                                    value="{if $logged}{$email|escape:'htmlall':'UTF-8'}{else}{/if}"
                                    {if $logged}readonly="readonly"{/if}>
                            </div>
                        </div>
                        {if $phone_visable == 1}
                        <div class="form-group row">
                            <label for="phone" class="col-md-4 form-control-label">{l s='Your phone' mod='formproduct'} {if $phone_obligatory == 1}<sup class="required">*</sup>{/if}</label>
                            <div class="col-md-8">
                                <input
                                    id="guest_phone"
                                    name="guest_phone"
                                    type="text"
                                    class="form-control texte"
                                    placeholder=""
                                    data-validate="isPhoneNumber"
                                    aria-describedby="sizing-addon1">
                            </div>
                        </div>
                        {/if}
                        <div class="form-group row">
                            <label for="message" class="col-md-4 form-control-label">{l s='Your Message' mod='formproduct'} <sup class="required">*</sup></label>
                            <div class="col-md-8">
                                <textarea
                                    id="guest_questions"
                                    name="guest_questions"
                                    class="form-control"
                                    placeholder=""
                                    data-validate="isCleanHtml"
                                    id="guest_questions"
                                    name="guest_questions"
                                    type="text"
                                    style="min-height:100px;width:100%;
                                    resize:both;
                                    resize: none;"></textarea>
                            </div>
                        </div>
                    {if $phone_visable == 1}
                        <div class="form-group row">
                            <div class="col-md-12"><label>{l s='How to be contacted' mod='formproduct'}</label></div>
                            <div class="col-md-12">
                                <label class="radio-inline" style = "display:none;">
                                        <input
                                        id="indifferent"
                                        name="guest_choix"
                                        type="radio"
                                        style = "display:none;"
                                        value="{l s='Indifferent' mod='formproduct'}">
                                        {l s='Indifferent' mod='formproduct'}<sup class="required">*</label>
                                    <label class="radio-inline">
                                    <input
                                        id="email"
                                        name="guest_choix"
                                        type="radio"
                                        value="{l s='Email' mod='formproduct'}">
                                        {l s='By email' mod='formproduct'}<sup class="required">* </label>
                                <label class="radio-inline">
                                    <input
                                        id="phone"
                                        name="guest_choix"
                                        type="radio"
                                        value="{l s='Phone' mod='formproduct'}">
                                        {l s='By phone' mod='formproduct'} <sup class="required">*</label>
                            </div>
                        </div>
                    {/if}
                    </section>
                </div>
                <div class="form-group row">
                    <div class="col-md-12">
                        <p>{l s='By submitting this form, I agree to the data entered being used to reply to my request for information products and services.' mod='formproduct'}</p>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-md-12">
                        <a href="#" data-dismiss="modal" aria-label="Close">{l s='Cancel' mod='formproduct'}</a>&nbsp;{l s='or' mod='formproduct'}&nbsp;
                        <div
                            id="sendQuest"
                            class="btn btn-primary"
                            name="sendQuest"
                            >{l s='Send my request' mod='formproduct'}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{/if}