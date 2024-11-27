// functions.js
function showContent(tabId) {
    // Fsheh të gjithë tab-et (përmbajtjet)
    var allTabs = document.querySelectorAll('.about-us-tab-content');
    allTabs.forEach(function(tab) {
        tab.classList.remove('active'); // Heq klasën "active" që fsheh përmbajtjen
    });

    // Trego tab-in që është klikuar
    var activeTab = document.getElementById(tabId);
    activeTab.classList.add('active'); // Shto klasën "active" për ta bërë të dukshëm

    // Përshtat butonin për ta aktivizuar atë
    var allButtons = document.querySelectorAll('.about-us-tab-links');
    allButtons.forEach(function(button) {
        button.classList.remove('active'); // Heq klasën "active" nga të gjitha butonat
    });

    var activeButton = document.querySelector(`[data-id="${tabId}"]`);
   
    activeButton.classList.add('active'); // Shto klasën "active" në butonin e klikuar

}

