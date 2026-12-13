package kopikirlah.domain

/** Pure functional evaluator untuk skor cupping & penentuan grade mutu SCAA. */
object CuppingEvaluator:

  private def validateSingleScore(label: String, value: Double): Either[String, Double] =
    if value.isNaN || value < 0.0 || value > 10.0 then
      Left(s"Nilai $label harus berada di antara 0.0 dan 10.0 (diterima: $value).")
    else
      Right(value)

  /** Validasi semua 6 atribut cupping menggunakan Either composition (for-comprehension). */
  def validateScores(
    aroma: Double,
    flavor: Double,
    aftertaste: Double,
    acidity: Double,
    body: Double,
    balance: Double
  ): Either[String, CuppingScores] =
    for
      a  <- validateSingleScore("Aroma", aroma)
      f  <- validateSingleScore("Flavor", flavor)
      af <- validateSingleScore("Aftertaste", aftertaste)
      ac <- validateSingleScore("Acidity", acidity)
      b  <- validateSingleScore("Body", body)
      ba <- validateSingleScore("Balance", balance)
    yield CuppingScores(a, f, af, ac, b, ba)

  /** Pattern matching dengan guard untuk klasifikasi grade mutu kopi. */
  def classifyGrade(totalScore: Double): CoffeeGrade = totalScore match
    case s if s >= 85.0 => CoffeeGrade.Specialty
    case s if s >= 80.0 => CoffeeGrade.Premium
    case _              => CoffeeGrade.Komersial

  def evaluate(scores: CuppingScores): CuppingEvaluation =
    val pairs      = scores.asList
    val sum        = pairs.map(_._2).foldLeft(0.0)(_ + _)
    val avg        = sum / pairs.size
    val totalScore = math.round(avg * 100.0) / 10.0 // skala 0 - 100 dengan 1 desimal
    val grade      = classifyGrade(totalScore)
    val strongest  = pairs.maxByOption(_._2).map(_._1).getOrElse("-")

    CuppingEvaluation(
      totalScore = totalScore,
      grade = grade,
      strongestAttribute = strongest
    )
