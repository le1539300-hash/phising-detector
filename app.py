from flask import Flask, request, jsonify
import pickle

app = Flask(__name__)
print("Loading model...")
with open("model_big.pkl","rb") as f:
    model = pickle.load(f)
with open("vec_big.pkl","rb") as f:
    vec = pickle.load(f)
print("Model loaded!")

@app.route("/predict", methods=["POST"])
def predict():
    text = request.form.get("text","")
    X = vec.transform([text])
    pred = model.predict(X)[0]
    prob = model.predict_proba(X)[0].max()*100 if hasattr(model, "predict_proba") else 80
    return jsonify({"pred": int(pred), "prob": int(prob)})

if __name__ == "__main__":
    app.run(port=5000)

