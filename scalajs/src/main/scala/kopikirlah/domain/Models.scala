package kopikirlah.domain

/** Model domain immutable untuk katalog produk kopi. */
final case class CatalogProduct(
  id: Int,
  code: String,
  name: String,
  origin: String,
  regionId: Option[Int],
  regionName: String,
  province: String,
  coffeeType: String,
  grade: String,
  roastLevel: String,
  sizeGram: Int,
  price: Long,
  stock: Int,
  cuppingScore: Double,
  description: String,
  imageUrl: String,
  detailUrl: String,
  hasIg: Boolean,
  idgNumber: String
)

enum SortOption:
  case CuppingDesc, PriceAsc, PriceDesc, NameAsc

object SortOption:
  def fromString(raw: String): SortOption = raw.trim.toLowerCase match
    case "price_asc"  => SortOption.PriceAsc
    case "price_desc" => SortOption.PriceDesc
    case "name_asc"   => SortOption.NameAsc
    case _            => SortOption.CuppingDesc

final case class CatalogFilter(
  query: String,
  origin: String,
  regionId: Option[Int],
  grade: String,
  roastLevel: String,
  sort: SortOption
)

/** Model domain immutable untuk keranjang & kalkulasi checkout. */
final case class CartItem(
  productId: Int,
  name: String,
  price: Long,
  qty: Int,
  weightGram: Int
)

enum CouponType:
  case Percentage, Flat

final case class CouponRule(
  code: String,
  couponType: CouponType,
  value: Double,
  minPurchase: Long,
  description: String
)

final case class CartSummary(
  subtotal: Long,
  discount: Long,
  couponMessage: Option[String],
  couponError: Option[String],
  totalWeightGram: Int,
  shippingCost: Long,
  taxAmount: Long,
  grandTotal: Long
)

/** Model domain immutable untuk evaluasi mutu cupping SCAA. */
enum CoffeeGrade(val label: String, val standardNote: String):
  case Specialty extends CoffeeGrade("Specialty", "Specialty Grade (SCAA Standar >= 85)")
  case Premium   extends CoffeeGrade("Premium", "Premium Grade (80 - 84.9)")
  case Komersial extends CoffeeGrade("Komersial", "Komersial Grade (< 80)")

final case class CuppingScores(
  aroma: Double,
  flavor: Double,
  aftertaste: Double,
  acidity: Double,
  body: Double,
  balance: Double
):
  val asList: List[(String, Double)] = List(
    "Aroma"      -> aroma,
    "Flavor"     -> flavor,
    "Aftertaste" -> aftertaste,
    "Acidity"    -> acidity,
    "Body"       -> body,
    "Balance"    -> balance
  )

final case class CuppingEvaluation(
  totalScore: Double,
  grade: CoffeeGrade,
  strongestAttribute: String
)
