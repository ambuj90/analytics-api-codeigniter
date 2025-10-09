function file_updated(){
    document.getElementById("fbtnfgv34").click();
}
window.addEventListener("message", (event) => {
  // optional: validate the sender
//   if (event.origin !== "https://app.analytcly.ai") return;

  if (event.data === "clickChatButton") {
    const btn = document.getElementById("chatBt456");
    if (btn) btn.click();
  }
});
function checkCityStateNow() {
    try {
        if (document.getElementById("pincode").value.length >= 6) {
            var url = "https://api.postalpincode.in/pincode/" + document.getElementById("pincode").value;
            var xmlHttp = new XMLHttpRequest();
            xmlHttp.onreadystatechange = function() {
                try {
                    if (xmlHttp.readyState == 4 && xmlHttp.status == 200) {
                        // document.getElementById("myPreloader123").style.display = "none";

                        var response = JSON.parse(xmlHttp.responseText)[0];

                        try {
                            if (response.Status.localeCompare("Success") == 0 &&
                                response.PostOffice.length > 0) {

                                var locat = response.PostOffice[0];
                                document.getElementById("city").value = locat.Block + "";
                                document.getElementById("state").value = locat.State + "";


                            }
                        } catch ($e) {

                            // alert($e + "-----1");
                        }

                    }
                } catch ($e) {

                    // alert($e + "");
                }
            }
            xmlHttp.open("GET", url, true); // true for asynchronous 
            xmlHttp.send(null);
            // document.getElementById("myPreloader123").style.display = "block";
        }
    } catch ($e) {
        // alert($e + "----------2");
    }
}
function checkCityStateNow1() {
    try {
        if (document.getElementById("post_pincode").value.length >= 6) {
            var url = "https://api.postalpincode.in/pincode/" + document.getElementById("post_pincode").value;
            var xmlHttp = new XMLHttpRequest();
            xmlHttp.onreadystatechange = function() {
                try {
                    if (xmlHttp.readyState == 4 && xmlHttp.status == 200) {
                        // document.getElementById("myPreloader123").style.display = "none";

                        var response = JSON.parse(xmlHttp.responseText)[0];

                        try {
                            if (response.Status.localeCompare("Success") == 0 &&
                                response.PostOffice.length > 0) {

                                var locat = response.PostOffice[0];
                                document.getElementById("post_city").value = locat.Block + "";
                                document.getElementById("post_state").value = locat.State + "";


                            }
                        } catch ($e) {

                            // alert($e + "-----1");
                        }

                    }
                } catch ($e) {

                    // alert($e + "");
                }
            }
            xmlHttp.open("GET", url, true); // true for asynchronous 
            xmlHttp.send(null);
            // document.getElementById("myPreloader123").style.display = "block";
        }
    } catch ($e) {
        // alert($e + "----------2");
    }
}

function onchnow(){
    document.getElementById("chbt1").click();
}