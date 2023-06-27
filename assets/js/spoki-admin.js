document.addEventListener('DOMContentLoaded', function () {
    /** Handle phone tel input text change */
    const phoneInputs = Array.from(document.querySelectorAll('.spoki-phone-container input[type="tel"]'));
    if (phoneInputs.length) {
        phoneInputs.forEach(c => c.addEventListener('keyup', function (e) {
            this.value = e.target.value.replace(/[^0-9]+/g, '');
        }))
    }

    /** Handle phone prefix input text change */
    const prefixInputs = Array.from(document.querySelectorAll('.spoki-phone-container .spoki-phone-prefix'));
    if (prefixInputs.length) {
        prefixInputs.forEach(c => c.addEventListener('keyup', function (e) {
            this.value = e.target.value.replace(/[^0-9\+]+/g, '');
            if (this.value.length && this.value[0] !== '+') {
                this.value = '+' + this.value;
            }
        }))
    }

    const form = document.querySelector('[name=spoki-options-form]');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (e.submitter.hasAttribute('enable-spoki-btn')) {
                e.preventDefault();
                e.submitter.classList.add('disabled');
                const formData = new FormData(form);
                const data = {};
                for (let [key, value] of formData.entries()) {
                    data[key] = value;
                }
                fetch(data['spoki_enable_url'], {
                    method: 'POST', body: JSON.stringify({
                        phone: data['_wp_spoki_setting[onboarding][prefix]'] + data['_wp_spoki_setting[onboarding][telephone]'],
                        email: data['_wp_spoki_setting[onboarding][email]'],
                        name: data['_wp_spoki_setting[onboarding][shop_name]']
                    }), headers: {
                        'Content-Type': 'application/json'
                    }
                }).then(r => r.json()).then(r => {
                    const {delivery_url, secret} = r;
                    if (delivery_url && secret) {
                        document.getElementsByName('_wp_spoki_setting[onboarding][spoki_onboarding_delivery_url]')[0].value = delivery_url;
                        document.getElementsByName('_wp_spoki_setting[onboarding][spoki_onboarding_secret]')[0].value = secret;
                        e.submitter.removeAttribute('enable-spoki-btn');
                        e.submitter.click();
                    } else {
                        e.submitter.classList.remove('disabled');
                        alert('Unable to enable Spoki');
                    }
                }).catch(e => {
                    e.submitter.classList.remove('disabled');
                    console.log(e);
                    alert('Unable to enable Spoki');
                })
            }
        })
    }
})