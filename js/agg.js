"use strict";


let app = new Vue({

    el: '#vue-app',

    data: {
        posts: getFreshData(),
        categories: getCategories()
    },

});
$('#clearFilterButton').hide();

/**
 * Получение страницу свежих новостей
 */
function getFreshData(){
    $.ajax('https://tokaev.ru/projects/tiger-test/api/get_cached_posts.php',
        {
            type: "POST",
            dataType: 'json',

            success: function (result) {
                app.$data.posts = result;
            },

            error: function (jqXHR, exception) {
                console.log(jqXHR);
                console.log(exception);
            }
        }
    );
}

/**
 * Получение категорий
 */
function getCategories(){

    $.ajax('https://tokaev.ru/projects/tiger-test/api/get_categories.php',
        {
            type: "POST",
            dataType: 'json',

            success: function (result) {
                app.$data.categories = result;
            },

            error: function (jqXHR, exception) {
            }
        }
    );

    // return
}

/**
 * Получить отфильтрованные статьи
 */
function getPostsByFilterIfNeed() {
    let selectedCategoryCode = $('#categoryDropdown')[0].getAttribute('selected_cat_code');
    let selectedPostDate = $('#postDate')[0].valueAsNumber;
// console.log()
    if (selectedCategoryCode == null && isNaN(selectedPostDate)) {
        $('#clearFilterButton').hide();
        return;
    }

    console.log('showwww_filter');
    $('#clearFilterButton').show();

    let jsonData = {};

    if (selectedCategoryCode != null) {
        jsonData.category = selectedCategoryCode;
    }

    if (!isNaN(selectedPostDate)) {
        let dateObj = new Date(selectedPostDate)
        let year = dateObj.getFullYear();
        let month = (dateObj.getMonth() + 1).toString().padStart(2, '0');
        let day = dateObj.getDate().toString().padStart(2, '0');
        jsonData.date = day + '-' + month + '-' + year;

    }
console.log(jsonData);
    $.ajax('https://tokaev.ru/projects/tiger-test/api/get_posts_by_filter.php',
        {
            data: jsonData,
            type: "POST",
            dataType: 'json',
            success: function (result) {
console.log(result);
                app.$data.posts = result;
            },

            error: function (jqXHR, exception) {
                // console.log(jqXHR);
                // console.log(exception);
            }
        }
    );

}

/**
 * Клик при выборе категории для фильра
 */
$('#categoryDropdown').on('click', function (selectedItem){
    $('#categoryDropdown')[0].setAttribute('selected_cat_code', selectedItem.target.getAttribute('cat_code'));
    $('#categoryFilterButton').text($(selectedItem.target).text());
console.log($('#categoryDropdown')[0].getAttribute('selected_cat_code'));
    getPostsByFilterIfNeed();
});

/**
 * Выбор даты новости, для фильтра
 */
$('#postDate').on('change', function (selectedDate){
console.log(selectedDate);
    getPostsByFilterIfNeed();
})

/**
 * Нажатие кнопки "Сбросить фильтр"
 */
$('#clearFilterButton').on('click', function () {
    clearCategoryFilter();
    clearDateFilter();
    $('#postDate')[0].setAttribute('selected_cat_code', null);
    $('#clearFilterButton').hide();
    getFreshData();
});

/**
 * Очистка эелемента фильтра по категории
 */
function clearCategoryFilter() {
    $('#categoryDropdown')[0].setAttribute('selected_cat_code', null);
    $('#categoryFilterButton').text('Категория не выбрана');
}

/**
 * Очистка элемента фильтра по дате новости
 */
function clearDateFilter() {
    console.log('ДатеКлиар');
    $('#postDate')[0].valueAsNumber = NaN;
}