from flask import Flask,request,jsonify

app = Flask(__name__)

@app.route("/api/server",methods=["POST"])
def server_yangu():
    data = request.get_json()

    name = data["name"]
    password = data["password"]

    if name == "isaac" and password == "isaac123":
        return jsonify({
            "status":"success",
            "message":"welcome user isaac",
            "user-role":"admin"
        })
    return jsonify({
            "status":"failed",
            "message":"invalid credintials"
        }),401

if __name__ == "__main__":
    app.run(debug=True,port=5000)