import os
from flask import Flask, request, jsonify
import pandas as pd
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.metrics.pairwise import cosine_similarity

app = Flask(__name__)

# ==========================================
# 1. MOVIE DATASET - 100 INDIAN MOVIES
# ==========================================

movie_data = [
    ("RRR", "Action Drama", "Two revolutionaries form a powerful friendship while fighting colonial rule.", "friendship freedom revolution action brotherhood"),
    ("Baahubali: The Beginning", "Action Fantasy", "A young man discovers his royal origins and a hidden kingdom.", "kingdom warrior fantasy adventure legacy"),
    ("Baahubali 2: The Conclusion", "Action Fantasy", "A prince discovers the truth behind his father's death.", "kingdom revenge warrior battle legacy"),
    ("Eega", "Fantasy Romance", "A murdered man returns as a fly seeking justice.", "rebirth revenge fantasy romance"),
    ("Jersey", "Sports Drama", "A former cricketer attempts a comeback for his son.", "cricket sports family determination"),
    ("Pushpa: The Rise", "Action Crime Drama", "A labourer rises through the red sandalwood smuggling world.", "forest smuggling ambition action"),
    ("Pushpa 2: The Rule", "Action Crime Drama", "Pushpa faces powerful rivals while expanding his influence.", "smuggling power rivalry action"),
    ("Salaar", "Action Thriller", "Two friends become involved in a powerful kingdom conflict.", "friendship kingdom action rebellion"),
    ("Kalki 2898 AD", "Sci-Fi Action Fantasy", "A bounty hunter becomes involved in a futuristic conflict.", "future mythology science fantasy"),
    ("Hanu-Man", "Superhero Fantasy", "A young man gains extraordinary powers connected to Hanuman.", "superhero mythology village fantasy"),
    ("Aditya 369", "Sci-Fi Adventure", "Travellers explore different periods using a time machine.", "time travel science history adventure"),
    ("Magadheera", "Action Fantasy Romance", "A modern man remembers his heroic past life.", "reincarnation warrior romance kingdom"),
    ("Arundhati", "Horror Fantasy Thriller", "A woman confronts an evil force connected to her family.", "supernatural mystery heritage horror"),
    ("Manam", "Fantasy Drama Romance", "A family discovers connections across generations.", "family reincarnation time romance"),
    ("Awe", "Psychological Thriller", "Unusual stories connect through a mysterious restaurant.", "psychological mystery thriller identity"),
    ("Kshanam", "Mystery Thriller", "A man returns to help find a missing child.", "missing person investigation suspense"),
    ("Goodachari", "Spy Thriller", "An intelligence agent uncovers a conspiracy.", "spy secret agent investigation action"),
    ("Evaru", "Crime Mystery Thriller", "A police investigation reveals conflicting stories.", "mystery crime investigation twists"),
    ("HIT: The First Case", "Crime Thriller", "A police officer investigates a missing woman.", "police missing person investigation"),
    ("HIT: The Second Case", "Crime Thriller", "A detective investigates a series of murders.", "detective serial crime investigation"),
    ("Rangasthalam", "Period Action Drama", "A man challenges a corrupt village leader.", "village politics revenge brotherhood"),
    ("Maharshi", "Drama Action", "An entrepreneur returns to his village to support farmers.", "farming village friendship social change"),
    ("Srimanthudu", "Action Drama", "A wealthy man adopts a village and improves its future.", "village development family action"),
    ("Bharat Ane Nenu", "Political Drama", "A young man becomes chief minister and pursues reforms.", "politics leadership governance reform"),
    ("Ala Vaikunthapurramuloo", "Family Comedy Drama", "A man discovers the truth about his birth.", "family identity comedy drama"),
    ("Athadu", "Action Thriller", "An assassin assumes another man's identity.", "identity action crime family"),
    ("Pokiri", "Action Crime Thriller", "An undercover officer infiltrates a criminal gang.", "undercover police gangster action"),
    ("Okkadu", "Action Romance", "A young athlete protects a woman from a powerful leader.", "kabaddi action romance protection"),
    ("Dookudu", "Action Comedy", "An undercover officer takes on a criminal.", "police undercover comedy action"),
    ("Race Gurram", "Action Comedy", "Two brothers become involved in a criminal plot.", "brothers action comedy crime"),
    ("Kick", "Action Comedy Thriller", "A thrill-seeking man gets involved in unusual events.", "thrill action comedy police"),
    ("Ready", "Romantic Comedy", "A young man helps reunite two feuding families.", "family romance comedy"),
    ("Fidaa", "Romance Drama", "A medical student falls in love with a village woman.", "romance family village relationship"),
    ("Sita Ramam", "Romance Drama", "A soldier and a woman connect through letters.", "love letters army mystery"),
    ("Hi Nanna", "Family Romance Drama", "A father tells his daughter a story about his past.", "father daughter family love memories"),
    ("Geetha Govindam", "Romantic Comedy", "A misunderstanding leads to an unexpected romance.", "romance comedy misunderstanding"),
    ("Tholi Prema", "Romance Drama", "Two young people experience love and personal growth.", "college romance emotions relationship"),
    ("Bommarillu", "Family Romance Comedy", "A young man struggles to make his own choices.", "family independence romance comedy"),
    ("Nuvvu Naaku Nachav", "Romantic Comedy", "A young man staying with a family develops feelings.", "family comedy romance"),
    ("Anand", "Romance Drama", "A young woman rebuilds her life and finds love.", "romance healing family drama"),
    ("Godavari", "Romance Drama", "Two travellers form a bond during a river journey.", "journey romance river relationships"),
    ("Malli Malli Idi Rani Roju", "Romance Drama", "A musician and an athlete share a long love story.", "love memories music sports"),
    ("Majili", "Romance Sports Drama", "A former cricketer deals with heartbreak.", "cricket romance heartbreak family"),
    ("Ninnu Kori", "Romance Drama", "A woman faces an unexpected reunion.", "love reunion relationships emotions"),
    ("Pelli Choopulu", "Romantic Comedy Drama", "Two strangers consider starting a food business.", "entrepreneurship romance comedy food"),
    ("Jathi Ratnalu", "Comedy", "Three friends face comic misunderstandings.", "friends comedy courtroom confusion"),
    ("F2: Fun and Frustration", "Comedy Family", "Two men deal with marriage and family frustrations.", "family marriage comedy friendship"),
    ("MAD", "College Comedy", "Three college roommates experience campus adventures.", "college friends comedy hostel"),
    ("Brochevarevarura", "Crime Comedy Thriller", "Three friends become involved in a complicated plan.", "friends crime comedy mystery"),
    ("Agent Sai Srinivasa Athreya", "Mystery Comedy Thriller", "A detective investigates an unusual case.", "detective mystery investigation comedy"),
    ("Mathu Vadalara", "Crime Comedy Thriller", "A delivery agent gets caught in strange events.", "crime comedy mystery delivery"),
    ("Karthikeya", "Mystery Thriller", "A medical student investigates an ancient temple mystery.", "temple mystery mythology investigation"),
    ("Karthikeya 2", "Adventure Mystery", "A doctor searches for an ancient object connected to Krishna.", "adventure mythology history mystery"),
    ("Virupaksha", "Supernatural Thriller", "A village is shaken by mysterious events.", "supernatural village mystery occult"),
    ("Masooda", "Horror Thriller", "A woman seeks help when strange events affect her daughter.", "horror supernatural family mystery"),
    ("Bhaagamathie", "Horror Thriller", "An officer is taken to a haunted mansion.", "haunted house supernatural mystery"),
    ("Kantara", "Action Thriller Drama", "A village conflict connects traditions and divine beliefs.", "forest folklore tradition action"),
    ("KGF: Chapter 1", "Action Crime Drama", "A young man rises through the Kolar gold mines.", "gold mines ambition gangster action"),
    ("KGF: Chapter 2", "Action Crime Drama", "Rocky faces powerful enemies while ruling the gold fields.", "gold mines power revenge action"),
    ("Vikram", "Action Crime Thriller", "A covert team investigates a dangerous drug network.", "undercover crime action"),
    ("Kaithi", "Action Thriller", "An ex-prisoner helps police officers during a dangerous night.", "action police rescue family"),
    ("Master", "Action Drama Thriller", "A teacher confronts a criminal network exploiting young people.", "teacher crime reform action"),
    ("Leo", "Action Thriller", "A cafe owner is drawn into a mysterious criminal world.", "identity action crime past"),
    ("Jailer", "Action Comedy Thriller", "A retired jailer takes on a dangerous criminal network.", "retired police family action"),
    ("2.0", "Sci-Fi Action", "A scientist and a robot confront a mysterious force.", "robots technology science"),
    ("Enthiran", "Sci-Fi Action Romance", "A scientist creates a humanoid robot with emotions.", "robot artificial intelligence science romance"),
    ("24", "Sci-Fi Thriller", "A watchmaker discovers a time-travel device.", "time travel watch science thriller"),
    ("Aayirathil Oruvan", "Fantasy Adventure", "An expedition searches for a lost ancient kingdom.", "lost kingdom adventure history fantasy"),
    ("Ponniyin Selvan: I", "Historical Action Drama", "Nobles navigate political intrigue in the Chola empire.", "chola empire history politics kingdom"),
    ("Ponniyin Selvan: II", "Historical Drama", "The Chola royal family faces succession conflicts.", "chola empire history royal family"),
    ("Mahanati", "Biographical Drama", "The life of a celebrated Indian actress is portrayed.", "cinema biography actress history"),
    ("Soorarai Pottru", "Drama", "An ambitious man works to make air travel accessible.", "aviation ambition entrepreneurship inspiration"),
    ("Alaipayuthey", "Romance Drama", "A young couple navigates married life.", "marriage romance relationships"),
    ("Ghajini", "Action Thriller Romance", "A man with memory loss seeks answers about his past.", "memory revenge investigation romance"),
    ("Ratsasan", "Crime Thriller", "A police officer investigates a series of murders.", "police investigation suspense crime"),
    ("Thuppakki", "Action Thriller", "An army officer uncovers a criminal network.", "army action investigation"),
    ("Sivaji: The Boss", "Action Drama", "A software engineer challenges corruption.", "social reform corruption action"),
    ("Mersal", "Action Thriller", "A doctor becomes involved in a medical mystery.", "medical mystery action social issue"),
    ("Thani Oruvan", "Action Crime Thriller", "An honest officer takes on a brilliant criminal.", "police mastermind crime investigation"),
    ("Drishyam", "Crime Thriller Drama", "A family man uses his knowledge to protect his family.", "family crime suspense police"),
    ("Drishyam 2", "Crime Thriller Drama", "A family faces renewed scrutiny over an old case.", "family investigation suspense secrets"),
    ("Premam", "Romance Comedy Drama", "A young man's relationships change through different stages.", "coming of age romance college"),
    ("Bangalore Days", "Comedy Drama Romance", "Three cousins experience friendship and life in a city.", "cousins friendship city romance"),
    ("Manjummel Boys", "Survival Thriller Drama", "A group of friends face a frightening challenge on a trip.", "friends cave survival rescue"),
    ("2018", "Survival Drama Thriller", "People face a devastating flood in Kerala.", "flood disaster survival community"),
    ("Lucifer", "Political Action Thriller", "A mysterious political figure becomes central to a power struggle.", "politics power action mystery"),
    ("Bheeshma Parvam", "Crime Action Drama", "A family patriarch faces conflict within his family.", "family gangster crime power"),
    ("Minnal Murali", "Superhero Comedy Drama", "A tailor gains superpowers after a lightning strike.", "superhero lightning village comedy"),
    ("Munjya", "Horror Comedy", "A young man encounters a supernatural presence.", "folklore supernatural horror comedy"),
    ("Stree", "Horror Comedy", "A small town faces mysterious disappearances.", "supernatural mystery comedy folklore"),
    ("Bajrangi Bhaijaan", "Drama Comedy", "A kind-hearted man helps a lost child reunite with family.", "child journey kindness family"),
    ("Dangal", "Sports Drama", "A former wrestler trains his daughters.", "wrestling sports family determination"),
    ("3 Idiots", "Comedy Drama", "Three engineering students challenge conventional education.", "college friendship comedy education"),
    ("Chhichhore", "Comedy Drama", "Former college friends reflect on friendship and success.", "college friendship life sports"),
    ("Andhadhun", "Mystery Thriller Comedy", "A pianist becomes entangled in a mysterious crime.", "piano crime suspense twists"),
    ("Tumbbad", "Horror Fantasy", "A man searches for treasure connected to an ancient legend.", "treasure folklore greed horror"),
    ("Ra.One", "Sci-Fi Action", "A video game character enters the real world.", "video game artificial intelligence superhero"),
    ("Krrish", "Superhero Sci-Fi Action", "A young man discovers extraordinary abilities.", "superhero science powers family"),
    ("Dhoom 2", "Action Crime Thriller", "A skilled thief challenges police with elaborate robberies.", "heist thief police chase action"),
    ("Sye", "Sports Action Drama", "Two college groups unite through rugby.", "rugby college rivalry teamwork sports")
]

movies = [
    {
        "title": title,
        "language": "Telugu",
        "genre": genre,
        "overview": overview,
        "keywords": keywords
    }
    for title, genre, overview, keywords in movie_data
]

df = pd.DataFrame(movies)

print("Total movies loaded:", len(df))


# ==========================================
# 2. MACHINE LEARNING MODEL
# ==========================================

df["features"] = (
    df["genre"] + " " +
    df["overview"] + " " +
    df["keywords"]
)

vectorizer = TfidfVectorizer(stop_words="english")
feature_matrix = vectorizer.fit_transform(df["features"])

similarity_matrix = cosine_similarity(feature_matrix)


# ==========================================
# 3. FORMAT MOVIE RESULT
# ==========================================

def movie_result(index, score=None):
    movie = df.iloc[index]

    result = {
        "title": movie["title"],
        "language": movie["language"],
        "genre": movie["genre"],
        "overview": movie["overview"]
    }

    if score is not None:
        result["match"] = round(float(score) * 100, 2)

    return result


# ==========================================
# 4. NATURAL LANGUAGE SEARCH
# ==========================================

def natural_search(query):
    query_vector = vectorizer.transform([query])

    scores = cosine_similarity(
        query_vector, feature_matrix
    )[0]

    indices = scores.argsort()[::-1]

    results = []

    for index in indices:
        if scores[index] <= 0:
            continue

        results.append(movie_result(index, scores[index]))

        if len(results) == 5:
            break

    return results


# ==========================================
# 5. SIMILAR MOVIES
# ==========================================

def recommend_similar(movie_name):
    matches = df[
        df["title"].str.lower() == movie_name.lower()
    ]

    if matches.empty:
        return []

    index = matches.index[0]

    scores = list(enumerate(similarity_matrix[index]))

    scores.sort(key=lambda x: x[1], reverse=True)

    results = []

    for movie_index, score in scores:
        if movie_index == index:
            continue

        results.append(movie_result(movie_index, score))

        if len(results) == 5:
            break

    return results


# ==========================================
# 6. PERSONALIZED RECOMMENDATIONS
# ==========================================

def personalized_recommendations(language, genre):
    results = df[
        (df["language"].str.lower() == language.lower()) &
        (df["genre"].str.contains(genre, case=False, regex=False))
    ]

    return [
        movie_result(index)
        for index in results.index
    ]


# ==========================================
# 7. API HOME
# ==========================================

@app.route("/", methods=["GET"])
def home():
    return jsonify({
        "status": "online",
        "message": "CineMind AI engine is running!",
        "total_movies": len(df)
    })


# ==========================================
# 8. SEARCH API
# ==========================================


@app.route("/movies", methods=["GET"])
def get_all_movies():
    all_movies = df[
        ["title", "language", "genre", "overview"]
    ].fillna("").to_dict(orient="records")

    return jsonify({
        "total": len(all_movies),
        "movies": all_movies
    })
 
 
@app.route("/recommend", methods=["POST"])
def recommend():
    data = request.get_json(silent=True) or {}

    query = str(data.get("query", "")).strip()

    if not query:
        return jsonify({
            "error": "Please enter a search query"
        }), 400

    return jsonify({
        "results": natural_search(query)
    })


# ==========================================
# 9. SIMILAR MOVIE API
# ==========================================

@app.route("/similar", methods=["POST"])
def similar():
    data = request.get_json(silent=True) or {}

    title = str(data.get("title", "")).strip()

    if not title:
        return jsonify({
            "error": "Movie title is required"
        }), 400

    results = recommend_similar(title)

    if not results:
        return jsonify({
            "error": "Movie not found"
        }), 404

    return jsonify({
        "results": results
    })


# ==========================================
# 10. PERSONALIZED API
# ==========================================

@app.route("/personalized", methods=["POST"])
def personalized():
    data = request.get_json(silent=True) or {}

    language = str(data.get("language", "")).strip()
    genre = str(data.get("genre", "")).strip()

    if not language or not genre:
        return jsonify({
            "error": "Language and genre are required"
        }), 400

    return jsonify({
        "results": personalized_recommendations(language, genre)
    })


# ==========================================
# 11. START SERVER
# ==========================================

if __name__ == "__main__":
    print("CineMind AI engine starting...")
    print("Total movies:", len(df))

    app.run(
        host="0.0.0.0",
        port=int(os.environ.get("PORT", 5000)),
        debug=False
    )
