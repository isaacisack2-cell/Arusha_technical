from flask import Flask,jsonify,request,render_template

app = Flask(__name__)

@app.route("/api/server",methods=["POST"])
def api_server():
    data = request.get_json()
    token = request.headers.get('token')

    if token != 'isaacisack206':
        return jsonify({
            'status':'error',
            'message':'invalid token for this session'
        })
    name = data["name"]
    password = data["password"]
    if name == "isaac" and password == "isaac123":
        return jsonify({
            "status":"success",
            "message":f"welcome admin {name}",
            "password":f"your password {password}"
        })
    return jsonify({
        "status":"failed",
        "message":"invalid cridentials"
    }),401

if __name__ == '__main__':
    app.run(debug=True,port=5000,host='0.0.0.0')