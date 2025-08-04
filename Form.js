/**
 * Script for form validation, inits in form.result.new
 * 
 * used packages from /node_modules
 * - JustValidate
 * - Choices
 * - PhoneMask
 */

/** 
 * init form
 */
Form = function (param) {
  const inputs = {
    req: '[required]',
    email: 'input[type=email]',
    phone: '.phone-mask',
  }
  const forms = document.querySelectorAll('form[name="' + param.formName + '"]');
  forms.forEach((form, i) => {
    const inited = 'form-initialized';
    if (form.classList.contains(inited))
      return false;

    // console.log('continued ' + i);

    // save message from param
    form.dataset.successMessage = param.successMessage;

    // init input phone mask
    const maskedPhone = new PhoneMask(form.querySelector(inputs.phone));

    // init select js input
    let selectJs = null;
    if (form.querySelector('select') !== null)
      selectJs = new window.Choices(form.querySelector('select'), {
        searchEnabled: false,
        itemSelectText: '',
        shouldSort: false
      });

    // init form validation
    const validate = new window.JustValidate(form, {
      validateBeforeSubmitting: true,
      errorLabelStyle: {}, // disable default color setting to html
      errorLabelCssClass: ['form__error'],
      errorFieldCssClass: ['form__input_error'],
    });
    // add init class
    form.classList.add(inited);

    const reqs = form.querySelectorAll(inputs.req)
    if (reqs !== null)
      reqs.forEach(input => {
        validate.addField(input, [
          {
            rule: 'required',
            errorMessage: 'Обязательное поле',
          },
          {
            validator: function (value, context) {
              if (input.tagName == 'SELECT') {
                if (validate.isSubmitted) {
                  const select = input.closest('.choices');
                  select.classList.toggle('form__input_error', value == '');
                }
              }
              return value !== '';
            }
          }
        ], {
          errorsContainer: input.closest('.form__item')
        })
      });

    if (form.querySelector(inputs.phone) !== null)
      validate.addField(inputs.phone, [
        {
          validator: function (value, context) {
            return maskedPhone.unmask !== '' && maskedPhone.unmask.length === 10;
          },
          errorMessage: 'Номер должен содержать 11 цифр',
        }
      ]);

    if (form.querySelector(inputs.email) !== null)
      validate.addField(inputs.email, [
        {
          rule: 'email',
          errorMessage: 'Неправильный email'
        },
      ]);

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (validate.isValid)
        ajaxForm(this, param.ajaxFile);
    });
  })
}

function formLoading(form) {
  form.classList.toggle('_loading');
}

function removeHtmlOnTime(time = 10000) {
  setTimeout(function () {
    const instance = $.fancybox.getInstance();
    if (!instance) return;

    instance.close();
  }, time)
}
function ajaxForm(obForm, link) {
  formLoading(obForm);
  let xhr = new XMLHttpRequest();
  xhr.open('POST', link);

  xhr.onload = function () {
    if (xhr.status != 200) {
      formLoading(obForm);
      alert(`Ошибка ${xhr.status}: ${xhr.statusText}`);
    } else {
      const json = JSON.parse(xhr.responseText);

      if (!json.success) {
        alert('Ошибка отправки формы')
        formLoading(obForm);
      } else {
        // Показываем сообщение об успешной отправке
        showSuccess(obForm.dataset.successMessage);
        removeHtmlOnTime();
        formLoading(obForm);
      }
    }
  };

  xhr.onerror = function () {
    formLoading(obForm);
    alert("Запрос не удался");
  };

  // Передаем все данные из формы
  xhr.send(new FormData(obForm));
}

function showSuccess(message) {
  let oldText = '';
  
  $.fancybox.open(
    {
      src: '#success-form',
      type: 'inline',
      opts: {
        closeExisting: true,
        hideScrollbar: true,
        touch: false,
        afterLoad: function (fancybox, current) {
          if (!message) return;

          const content = current.$content;
          const p = content[0].querySelector('p');
          oldText = p.innerHTML;
          p.innerHTML = message;
        },
        afterClose: function (fancybox, current) {
          if (!oldText) return;

          const content = current.$content;
          const p = content[0].querySelector('p');
          p.innerHTML = oldText;
        }
      },
    })
}