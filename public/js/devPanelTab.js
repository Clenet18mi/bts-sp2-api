function showTable(type) {
    document.querySelectorAll('[id$="-table"]').forEach((table) => {
        table.classList.add("hidden");
    });

    const selectedTable = document.getElementById(`${type}-table`);
    if (selectedTable) {
        selectedTable.classList.remove("hidden");
    }

    const newUrl = `${window.location.pathname}?table=${type}`;
    window.history.pushState({ path: newUrl }, '', newUrl);

    sessionStorage.setItem('lastUrl', newUrl);
}

function getTableType() {
    const urlParams = new URLSearchParams(window.location.search);
    const tableTypeFromUrl = urlParams.get('table');

    if (tableTypeFromUrl) {
        return tableTypeFromUrl;
    }

    const lastUrl = sessionStorage.getItem('lastUrl');
    if (lastUrl) {
        const storedUrlParams = new URLSearchParams(new URL(lastUrl).search);
        return storedUrlParams.get('table') || 'migrations';
    }

    return 'migrations';
}

window.addEventListener('load', () => {
    const tableType = getTableType();
    showTable(tableType);
});
