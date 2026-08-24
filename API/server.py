from flask import Flask,request,jsonify


app = Flask(__name__)

@app.route("/api/server",methods=["POST"])
def api_server():
    data = request.get_json()
    name = data['name']
    password = data['password']

    if name == "isaac" and password == "isaac123":
        return jsonify({
            "status":"success",
            "message":f"welcome back {name}",
            "hints":f"remember your password is {password}"
        })
    return jsonify({
        "status":"failed",
        "message":"invalid credentials"
    }),401

if __name__ == "__main__":
    app.run(debug=True)