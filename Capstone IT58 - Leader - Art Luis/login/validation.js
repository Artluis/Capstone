const validator = new JustValidate("#signup");

validator
    .addField(("#fname"), [
        {
            rule: "required"
        }
    ])
    .addField("#lname", [
        {
            rule: "required"
        }
    ])
    .addField("#uname", [
        {
            rule: "required"
        }
    ])
    .addField("#email", [
        {
            rule: "required"
        },
        {
            rule: "email"
        },
        {
            validator: (value) => () => {
                return fetch("validate-email.php?email=" + encodeURIComponent(value))
                       .then(function(response) {
                           return response.json();
                       })
                       .then(function(json) {
                           return json.available;
                       });
            },
            errorMessage: "email is already taken"
        }
    ])
    .addField(("#mobileno"), [
        {
            rule: "required"
        }
    ])
    .addField("#address", [
        {
            rule: "required"
        }
    ])
    .addField("#password", [
        {
            rule: "required"
        },
        
    ])
    .addField("#confirmPassword", [
        {
            validator: (value, fields) => {
                return value === fields["#password"].elem.value;
            },
            errorMessage: "Passwords should match"
        }
    ])
    .onSuccess((event) => {
        document.getElementById("signup").submit();
    });
    
    
    
    
    
    
    
    
    
    
    
    
    