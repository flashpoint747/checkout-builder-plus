document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.cbp-tab');
    const contents = document.querySelectorAll('.cbp-tab-content');

    tabs.forEach(function (tab) {

        tab.addEventListener('click', function () {

            const target = tab.dataset.tab;

            tabs.forEach(function (item) {
                item.classList.remove('active');
            });

            contents.forEach(function (content) {
                content.style.display = 'none';
            });

            tab.classList.add('active');

            const selectedContent = document.getElementById(target);

            if (selectedContent) {
                selectedContent.style.display = 'block';
            }

        });

    });

});