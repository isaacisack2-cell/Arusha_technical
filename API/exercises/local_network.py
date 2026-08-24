from flask import Flask,jsonify,request

app = Flask(__name__)

@app.route("/")
def localhost():
    return "<h1>hellow this is local hosting</h1>"

if __name__ == '__main__':
    app.run(debug=True, host='0.0.0.0', port=5000)