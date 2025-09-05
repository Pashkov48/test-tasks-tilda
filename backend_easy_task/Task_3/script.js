const CITY_PHONES = {
    'Москва': '+7 (495) 123-45-67',
    'Санкт-Петербург': '+7 (812) 987-65-43',
    'Новосибирск': '+7 (383) 456-78-90',
    'Екатеринбург': '+7 (343) 234-56-78',
    'Казань': '+7 (843) 345-67-89',
    'Липецк': '+7 (4742) 123-456',
    'default': '8-800-000-00-00'
};


function updatePhone(city) {
    const phoneNumber = CITY_PHONES[city] || CITY_PHONES.default;

    const headerPhone = document.getElementById('header-phone');
    const footerPhone = document.getElementById('footer-phone');

    [headerPhone, footerPhone].forEach(element => {
        element.textContent = phoneNumber;
        element.href = `tel:${phoneNumber.replace(/\D/g, '')}`;
        element.classList.add('phone-change');
        setTimeout(() => element.classList.remove('phone-change'), 600);
    });

    const cityName = city === 'default' ? 'По России' : city;
    document.getElementById('header-city').textContent = cityName;
    document.getElementById('footer-city').textContent = cityName;

    localStorage.setItem('user_city', city);
}

function loadSavedCity() {
    const savedCity = localStorage.getItem('user_city');
    if (savedCity) {
        updatePhone(savedCity);
        document.getElementById('city-select').value = savedCity;
    }
}

document.getElementById('city-select').addEventListener('change', function () {
    const selectedCity = this.value;
    updatePhone(selectedCity);
});

document.addEventListener('DOMContentLoaded', function () {
    loadSavedCity();
});