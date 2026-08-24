from flask import Flask,jsonify,request,render_template
import random
import string

app = Flask(__name__)

@app.route("/", methods=["POST","GET"])
def home():
    if request.method == "POST":
        name = request.form['username']
        set_password = request.form['set_password']
        confirm_password = request.form["confirm_password"]
        
        if set_password != confirm_password:
            message = "password must be identical"
            return render_template("index.html",message=message)
        elif len(set_password) < 8 or len(confirm_password) < 8:
            message = "password must be atleast 8 characters"
            return render_template("index.html",message=message)
        else:
            return render_template("welcome.html")

    return render_template("index.html")




@app.route("/api/server/otp", methods=["POST"])
def generate_otp():
    auth = request.get_json()
    api_token = request.headers.get("sessiontoken")

    name = auth["name"]
    password = auth["password"]

    if name == "isaac" and password == "isaac123" and api_token == "123":
        pool = string.digits + string.ascii_letters
        otp = ""
        for i in range(4):
            char = random.choice(pool)
            otp += char
        return jsonify({
            "status":"successfull",
            "message":f"welcome back {name} yor passsword {password} is saved",
            "OTP":otp
        }),200
    return jsonify({
            "status":"failed",
            "message":f"unknown/invalid credentials for {name} and password {password}"
    }),401

if __name__ == "__main__":
    app.run(debug=True,host='0.0.0.0',port=5000)