var base_url = "http://localhost/my_projects/InvoicingAiTool/ReinverviewReactAdminB2b/";
if (location.origin.includes("localhost")) {
    base_url = "http://localhost/my_projects/InvoicingAiTool/ReinverviewReactAdminB2b/";
} else if (location.origin.includes("www")) {
    base_url = "https://api.analytcly.ai/";
} else {
    base_url = "https://api.analytcly.ai/";
}

var mainApp = angular.module("crmApp456", ['ngRoute']);

function valField1($scope, $field, $msg) {
    if ($field.length > 0) {
        return true;
    } else {
        showMsg2($scope, "danger", $msg);
        return false;
    }
}


function showMsg2($scope, $type, $msg) {
    document.getElementById("alert_body23").innerHTML = $msg;
    document.getElementById("albt56").click();
}


function showMsg1($msgBox, $type, $msg1, $msg) {
    document.getElementById("alert_body23").innerHTML = $msg1;
    document.getElementById("albt56").click();
}