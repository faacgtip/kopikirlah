package kopikirlah.domain

import scala.annotation.tailrec

/** Pure functional calculator untuk keranjang, diskon kupon, ongkir, dan PPN. */
object CartCalculator:

  private val TaxRate = 0.11

  /** Rekursi tail-recursive untuk menghitung total (harga, beratGram) tanpa var/loop imperatif. */
  @tailrec
  private def accumulateTotals(
    remaining: List[CartItem],
    accSubtotal: Long,
    accWeight: Int
  ): (Long, Int) =
    remaining match
      case Nil => (accSubtotal, accWeight)
      case item :: tail =>
        val qty = math.max(0, item.qty)
        accumulateTotals(
          tail,
          accSubtotal + (item.price * qty),
          accWeight + (item.weightGram * qty)
        )

  /** Validasi & kalkulasi kupon menggunakan Option + Either untuk error handling murni. */
  def applyCoupon(
    subtotal: Long,
    rawCode: String,
    coupons: List[CouponRule]
  ): Either[String, (Long, String)] =
    val normalized = rawCode.trim.toUpperCase
    if normalized.isEmpty then Right((0L, ""))
    else
      val maybeCoupon: Option[CouponRule] =
        coupons.find(_.code.equalsIgnoreCase(normalized))

      maybeCoupon.toRight(s"Kode kupon '$normalized' tidak ditemukan atau tidak aktif.")
        .flatMap { coupon =>
          if subtotal < coupon.minPurchase then
            Left(
              s"Minimal belanja untuk kupon ${coupon.code} adalah ${formatRupiah(coupon.minPurchase)}."
            )
          else
            val rawDiscount = coupon.couponType match
              case CouponType.Percentage => math.round(subtotal * (coupon.value / 100.0))
              case CouponType.Flat       => math.round(coupon.value)
            val clampedDiscount = math.min(subtotal, math.max(0L, rawDiscount))
            Right((clampedDiscount, s"Kupon ${coupon.code} aktif (${coupon.description})"))
        }

  def calculateShipping(totalWeightGram: Int, ratePerKg: Long): Long =
    if totalWeightGram <= 0 then 0L
    else
      val kgRoundedUp = math.max(1, math.ceil(totalWeightGram / 1000.0).toInt)
      kgRoundedUp * ratePerKg

  def calculateSummary(
    items: List[CartItem],
    rawCouponCode: String,
    coupons: List[CouponRule],
    shippingRatePerKg: Long
  ): CartSummary =
    val (subtotal, totalWeightGram) = accumulateTotals(items, 0L, 0)
    val couponOutcome               = applyCoupon(subtotal, rawCouponCode, coupons)

    val (discount, couponMsg, couponErr) = couponOutcome match
      case Right((disc, msg)) => (disc, if msg.nonEmpty then Some(msg) else None, None)
      case Left(err)          => (0L, None, Some(err))

    val shippingCost = calculateShipping(totalWeightGram, shippingRatePerKg)
    val taxableBase  = math.max(0L, subtotal - discount)
    val taxAmount    = math.round(taxableBase * TaxRate)
    val grandTotal   = taxableBase + shippingCost + taxAmount

    CartSummary(
      subtotal = subtotal,
      discount = discount,
      couponMessage = couponMsg,
      couponError = couponErr,
      totalWeightGram = totalWeightGram,
      shippingCost = shippingCost,
      taxAmount = taxAmount,
      grandTotal = grandTotal
    )

  /** Format angka menjadi Rupiah (pure function). */
  def formatRupiah(amount: Long): String =
    val absStr = math.abs(amount).toString
    val grouped = absStr.reverse.grouped(3).mkString(".").reverse
    if amount < 0 then s"-Rp $grouped" else s"Rp $grouped"
