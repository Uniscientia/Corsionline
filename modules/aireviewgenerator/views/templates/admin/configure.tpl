{*
* 2007-2023 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2023 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*}

<button type="button" class="collapsible active" style="font-size: initial;">
<i class="icon-close" style="color: white;float: left;font-size: 24px;padding-right: 10px;display: none;"></i>

<i class="icon-check" style="color: white;float: left;font-size: 24px;padding-right: 10px;display: none;"></i>
  {l s='Billing and Account Details' mod='aireviewgenerator'} <i class="icon-plus" style="color: white;float: right;font-size: 24px;display: none;"></i>
<i class="icon-minus" style="color: white;float: right;font-size: 24px;"></i>
</button>

<div id="ai_prestashop" style="display:block;">
  <prestashop-accounts></prestashop-accounts>
  <div id="prestashop-cloudsync"></div>
  <div id="ps-billing"></div>
  <div id="ps-modal"></div>
</div>
<script src="{$urlAccountsCdn|escape:'htmlall':'UTF-8'}" rel="preload"></script>
<script src="{$urlBilling|escape:'htmlall':'UTF-8'}" rel="preload"></script>

<script>
    window?.psaccountsVue?.init();
    if(window.psaccountsVue.isOnboardingCompleted() != true)
    {
       setTimeout(() => {
            disableSettingsForm();
        }, 200);
    } else {
      setTimeout(() => {
            disableSettingsForm();
      }, 200);
      $(".icon-check").css('display','block');
      $(".icon-close").css('display','none');
      window.psBilling.initialize(window.psBillingContext.context, '#ps-billing', '#ps-modal', (type, data) => {
            planName = data.subscription.plan_id;
            is_cancel = data.subscription.cancelled_at;
            enableSettingsForm();
            if (is_cancel) {
              disableSettingsForm();
            }
            
            // Event hook listener
              switch (type) {
                // Hook triggered when PrestaShop Billing is initialized
                  case window.psBilling.EVENT_HOOK_TYPE.BILLING_INITIALIZED:
                      console.log('Billing initialized', data);
                      break;
                // Hook triggered when the subscription is created or updated
                  case window.psBilling.EVENT_HOOK_TYPE.SUBSCRIPTION_UPDATED:
                      console.log('Sub updated', data);
                    break;
                // Hook triggered when the subscription is cancelled
                  case window.psBilling.EVENT_HOOK_TYPE.SUBSCRIPTION_CANCELLED:
                      console.log('Sub cancelled', data);
                      disableSettingsForm();
                      break;
              }
      });
    }
    
    if (!initializeExecuted) {
      setTimeout(() => {
            disableSettingsForm();
        }, 200);
    }

    
    function enableSettingsForm() {
        var moduleForm = document.getElementById('defaultForm');
        moduleForm.classList.remove("disable-form");
        $(".icon-check").css('display','block');
        $(".icon-close").css('display','none');
    }

    function disableSettingsForm() {
        var moduleForm = document.getElementById('defaultForm');
        moduleForm.classList.add("disable-form");
        $("#ai_prestashop").css("display", "block");
        $(".icon-minus").css('display','block');
        $(".icon-plus").css('display','none');

        $(".icon-check").css('display','none');
        $(".icon-close").css('display','block');
    }
    // CloudSync
    const cdc = window.cloudSyncSharingConsent;
    cdc.init('#prestashop-cloudsync');
    cdc.on('OnboardingCompleted', function (isCompleted) {
      if (isCompleted) {
            displayModuleConfigurationsForm();
        } else {
            document.getElementById('ps-billing').innerHTML = '';
        }
    });
    cdc.isOnboardingCompleted(function (isCompleted) {
        if (isCompleted) {
            displayModuleConfigurationsForm();
        } else if (window.psaccountsVue.isOnboardingCompleted()) {
        }
    });

    function displayModuleConfigurationsForm () {
        // document.getElementById('gpt_configuration_form').style.display = 'block';

        if (hasSubscription) {
        }
        var gptModuleInstance = new ChatGptModule({
                endPoint: backendEndpointUrl
            });
        if (typeof isShopAssociated == 'undefined' || !isShopAssociated) {
            gptModuleInstance.associateShop(function (moduleObject, xhr) {
                if (xhr && xhr.status == 200) {
                    displaySubscriptionStatistic();
                }
            });
        } else {
            displaySubscriptionStatistic();
        }

        // cleaning billing panel
        document.getElementById('ps-billing').innerHTML = '';

        /*********************
        * PrestaShop Billing *
        * *******************/
        window.psBilling.initialize(window.psBillingContext.context, '#ps-billing', '#ps-modal', function (type, data) {
            // Event hook listener
            switch (type) {
                // Hook triggered when PrestaShop Billing is initialized
                case window.psBilling.EVENT_HOOK_TYPE.BILLING_INITIALIZED:
                    console.log('Billing initialized', data);
                    break;
                // Hook triggered when the subscription is created or updated
                case window.psBilling.EVENT_HOOK_TYPE.SUBSCRIPTION_UPDATED:
                    displaySubscriptionStatistic();
                    break;
                // Hook triggered when the subscription is cancelled
                case window.psBilling.EVENT_HOOK_TYPE.SUBSCRIPTION_CANCELLED:
                    displaySubscriptionStatistic();
                    break;
            }
        });
    }
</script>



<form method="POST" class="defaultForm form-horizontal" id="defaultForm" action="" enctype="multipart/form-data">
  <input type="hidden" name="submitConfiguration" value="1">
  <div class="panel" id="fieldset_0">
    <div class="panel-heading">
      <i class="icon-gear"></i>{l s='Settings' mod='aireviewgenerator'}
    </div>
    <!-- <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI API KEY' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-7">
          <input required="required" type="password" name="api_key" id="api_key" value="{if isset($api_key) && $api_key}{$api_key}{/if}" class="">
          <p class="help-block"> {l s='Enter your API KEY in order to use the module. Get Secret key From:' mod='aireviewgenerator'} <a href="https://platform.openai.com/account/api-keys" target="_blank">https://platform.openai.com/account/api-keys</a>
          </p>
        </div>
      </div>
    </div> -->
    <!-- <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI Model' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-5">
          <input required="required" type="text" name="api_model" id="api_model" value="{if isset($api_model) && $api_model}{$api_model}{/if}" class="">
          <p class="help-block"> {l s='Enter your API Model. Example: gpt-3.5-turbo - Get Model List From:' mod='aireviewgenerator'} <a href="https://platform.openai.com/docs/models/overview" target="_blank">https://platform.openai.com/docs/models/overview</a>
          </p>
        </div>
      </div>
    </div> -->

    <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI Model' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-5">

          <select class="form-control fixed-width-xxl " name="api_model" id="api_model">
            <option value="1" {if isset($api_model) AND $api_model ==1}selected="selected"{/if}>{l s='gpt-3.5-turbo' mod='aireviewgenerator'}</option>
            <option value="2" {if isset($api_model) AND $api_model ==2}selected="selected"{/if}>{l s='GPT-4' mod='aireviewgenerator'}</option>
            <option value="3" {if isset($api_model) AND $api_model ==3}selected="selected"{/if}>{l s='text-davinci-003' mod='aireviewgenerator'}</option>
            <option value="4" {if isset($api_model) AND $api_model ==4}selected="selected"{/if}>{l s='text-curie-001 ' mod='aireviewgenerator'}</option>
            <option value="5" {if isset($api_model) AND $api_model ==5}selected="selected"{/if}>{l s='text-babbage-001' mod='aireviewgenerator'}</option>
            <option value="5" {if isset($api_model) AND $api_model ==6}selected="selected"{/if}>{l s='text-ada-001' mod='aireviewgenerator'}</option>
          </select>
          <p class="help-block"> {l s='Select your API Model. Get Model List From:' mod='aireviewgenerator'} <a href="https://platform.openai.com/docs/models/overview" target="_blank">https://platform.openai.com/docs/models/overview</a>
          </p>
        </div>
      </div>
    </div>

    <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3 required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI Max Token' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-5">
          <input required="required" type="text" name="api_max_token" id="api_max_token" value="{if isset($api_max_token) && $api_max_token}{$api_max_token|escape:'htmlall':'UTF-8'}{/if}" class="">
          <p class="help-block"> {l s='Limits the number of tokens that can be generated in a single request:' mod='aireviewgenerator'}
          </p>
        </div>
      </div>
    </div>
    <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3 required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI Temperature' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-5">
          <input required="required" type="text" name="api_temperature" id="api_temperature" value="{if isset($api_temperature) && $api_temperature}{$api_temperature|escape:'htmlall':'UTF-8'}{/if}" class="">
          <p class="help-block"> {l s='Parameter that controls the “creativity” or randomness of the text, 0 to 1:' mod='aireviewgenerator'}
          </p>
        </div>
      </div>
    </div>

   
    <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3 required">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='OpenAI Cron Url Token' mod='aireviewgenerator'} </span>
        </label>
        <div class="col-lg-5">
          <input required="required" type="text" name="cron_token" id="cron_token" value="{if isset($cron_token) && $cron_token}{$cron_token|escape:'htmlall':'UTF-8'}{/if}" class="">
          <p class="help-block"> {l s='Non refresh token which you need to set with Cron Link:' mod='aireviewgenerator'}
          </p>
        </div>
        <div class="col-lg-3">
          <button type="button" id="generate_token" onclick="handleButton2();" name="generate_token" class="btn btn-default"> {l s='Generate Token' mod='aireviewgenerator'} </button>
        </div>
      </div>
    </div>
    <div class="form-wrapper">
      <div class="form-group">
        <label class="control-label col-lg-3">
          <span class="label-tooltip" data-toggle="tooltip" data-html="true">{l s='Cron Url to Auto Generate Product review' mod='aireviewgenerator'} </span>
        </label>
        <div class="control-label col-lg-5">
          <p class="help-block"> {l s='To Make auto reviews for the products with OpenAI, the CRON JOB needs to be executed in Cron Job module:' mod='aireviewgenerator'} <br>
            <span class="cron-command">
              <strong>
                <em>
                  <span class="cron-target">{$crol_url|escape:'htmlall':'UTF-8'}</span>
                </em>
              </strong>
            </span>
          </p>
        </div>
      </div>
    </div>
    <div class="clearfix"></div>
    <div class="panel-footer">
      <button type="submit" value="1" name="submitAireviewgeneratorModule" class="btn btn-default pull-right">
        <i class="process-icon-save"></i> {l s='Save' mod='aireviewgenerator'} </button>
      <a class="btn btn-default" onclick="javascript:window.history.back();">
        <i class="process-icon-cancel"></i> {l s='Cancel' mod='aireviewgenerator'} </a>
    </div>
  </div>
</form>

<script type="text/javascript">
  var input = document.getElementById('api_max_token');

    input.addEventListener('input', function() {
      var value = input.value;
      var numericValue = value.replace(/[^0-9\.]/g, '');

      if (value !== numericValue) {
        input.value = numericValue;
      }
    });

    var api_temperature = document.getElementById('api_temperature');

    api_temperature.addEventListener('input', function() {
      var value = api_temperature.value;
      var numericValue = value.replace(/[^0-9\.]/g, '');

      if (value !== numericValue) {
        api_temperature.value = numericValue;
      }
    });

  function handleButton2() {
    var token = randomPassword(32);
      document.getElementById('cron_token').value = token;
    }
    function randomPassword(length) {
         var chars = "ABCDEFGHIJKLMNOP1234567890";
         var pass = "";
         for (var x = 0; x < length; x++) {
             var i = Math.floor(Math.random() * chars.length);
             pass += chars.charAt(i);
         }
         return pass;
    }
</script>


<script>
var coll = document.getElementsByClassName("collapsible");
var i;

for (i = 0; i < coll.length; i++) {
  coll[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var ai_prestashop = this.nextElementSibling;
    if (ai_prestashop.style.display === "block") {
      ai_prestashop.style.display = "none";
      $(".icon-minus").css('display','none');
      $(".icon-plus").css('display','block');
    } else {
      ai_prestashop.style.display = "block";
      $(".icon-minus").css('display','block');
      $(".icon-plus").css('display','none');
    }
  });
}
</script>

<style type="text/css">
  .disable-form {
/*    display: none;*/
  opacity: 0.5;
  position: relative;
  z-index: -1;
}

.collapsible {
  background-color: #777;
  color: white;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
}

#content  .active, #content .collapsible:hover {
  background-color: #555;
}

.ai_prestashop {
  padding: 0 18px;
  overflow: hidden;
  background-color: #f1f1f1;
}

</style>