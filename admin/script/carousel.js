
    let general_data, contacts_data;
    let team_s_form = document.getElementById("team_s_form");
    // let member_name_inp = document.getElementById("member_name_inp");
    let caruosel_picture_inp = document.getElementById("caruosel_picture_inp");
    team_s_form.addEventListener('submit', function(e) {
        e.preventDefault();
        add_carousel();
    });
    function add_carousel() {
        let data = new FormData();
        data.append('picture', caruosel_picture_inp.files[0]);
        data.append('add_carousel', ''); // Appending the form action identifier
        fetch('ajax/carousel_crud.php', {
                method: 'POST',
                body: data
            })
            .then(response => response.text())
            .then(responseText => {
                var myModalEl = document.getElementById('editCarousel');
                var modal = bootstrap.Modal.getInstance(myModalEl);
                modal.hide();
                console.log(responseText);
                let trimmedResponse = responseText.trim();
                if (trimmedResponse == 'inv_img') {
                    alert('error', 'Only JPG and PNG images are allowed');
                } else if (trimmedResponse == 'inv_size') {
                    alert('error', 'Images should be less than 2MB!');
                } else if (trimmedResponse == 'Upload_failed') {
                    alert('error', 'Images upload failed. Server Down!');
                } else {
                    alert("success", 'New member added!');
                    caruosel_picture_inp.value = '';
                    get_carousel();
                }
            })
            .catch(error => {
                console.error('error:', error);
            });
    }
    function get_carousel() {
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/carousel_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        // Define a callback function
        xhttp.onload = function() {
            document.getElementById('team-data').innerHTML = this.responseText;
        }
        // Send a request
        xhttp.send("get_carousel");
    }

    function rem_carousel(val) {
        let xhttp = new XMLHttpRequest(); // Create an XMLHttpRequest object
        xhttp.open("POST", "ajax/carousel_crud.php", true);
        xhttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhttp.onload = function() {
            console.log("Server Response: ", xhttp.responseText); // Log the full response for debugging
            if (this.responseText == 1) {
                alert('success', 'Carousel removed!');
                get_carousel(); // Assuming get_members() fetches updated member list
            } else {
                alert('error', 'Server down!'); // Show detailed error from server
            }
        }
         console.log('Sending:', 'rem_carousel=' + val);
        xhttp.send('rem_carousel=' + val); // Send the ID of the member to be removed
    }
    window.onload = function() {
        get_carousel()
    }
