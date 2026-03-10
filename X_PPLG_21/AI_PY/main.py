import google.generativeai as genai

# ambil model
model = genai.GenerativeModel("gemini-3-flash-preview")

#menggunakan key API sendiri
genai.configure(api_key="AIzaSyAp5P2JMuOMYPa7mwx_30pwOuY3ODSde00")

#pertanyaan
ask = input("mau tanya apa?")

# mengolah isi dari pertanyaan
response = model.generate_content(ask)

#output
print(response.text)
