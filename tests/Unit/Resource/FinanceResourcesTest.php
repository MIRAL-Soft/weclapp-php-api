<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\DTO\AccountingTransactionDetailDTO;
use miralsoft\weclapp\api\DTO\CashAccountCashCountItemDTO;
use miralsoft\weclapp\api\DTO\PaymentApplicationDTO;
use miralsoft\weclapp\api\DTO\PeriodDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The nine finance entities added in 2.2.0.
 *
 * The payloads are shaped after records read from a live tenant, with names and record numbers
 * replaced by neutral ones. Fields that came back absent there are exercised as null, so that
 * what the tenant does not populate is written down rather than assumed.
 *
 * Four of these entities carry nested objects the API has no endpoint for: a financial year
 * carries its periods, an open item its payment applications, a transaction its posting lines
 * and a register sheet its cash count. Those are hydrated into DTOs of their own and checked
 * here too.
 */
class FinanceResourcesTest extends TestCase
{
    /**
     * Accessor on WeclappClient, endpoint, DTO class.
     *
     * @return array<string, array{string, string, class-string}>
     */
    public static function resources(): array
    {
        $dto = 'miralsoft\weclapp\api\DTO\\';

        return [
            'bankAccount'            => ['bankAccounts', 'bankAccount', $dto . 'BankAccountDTO'],
            'bankTransaction'        => ['bankTransactions', 'bankTransaction', $dto . 'BankTransactionDTO'],
            'ledgerAccount'          => ['ledgerAccounts', 'ledgerAccount', $dto . 'LedgerAccountDTO'],
            'financialYear'          => ['financialYears', 'financialYear', $dto . 'FinancialYearDTO'],
            'salesOpenItem'          => ['salesOpenItems', 'salesOpenItem', $dto . 'SalesOpenItemDTO'],
            'accountingTransaction'  => [
                'accountingTransactions',
                'accountingTransaction',
                $dto . 'AccountingTransactionDTO',
            ],
            'cashAccount'            => ['cashAccounts', 'cashAccount', $dto . 'CashAccountDTO'],
            'cashAccountSheet'       => ['cashAccountSheets', 'cashAccountSheet', $dto . 'CashAccountSheetDTO'],
            'cashAccountTransaction' => [
                'cashAccountTransactions',
                'cashAccountTransaction',
                $dto . 'CashAccountTransactionDTO',
            ],
        ];
    }

    /**
     * @param list<Response> $responses
     * @param array<int, array<string, mixed>> $history
     */
    private function makeClient(array $responses, array &$history): WeclappClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));

        return new WeclappClient(
            new WeclappConfig(tenant: 'test', token: 'fake-value', maxRetries: 0),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    /**
     * @param array<string, mixed> $payload
     */
    private function clientFor(array $payload, array &$history): WeclappClient
    {
        return $this->makeClient([new Response(200, [], (string) json_encode($payload))], $history);
    }

    /**
     * @param list<array<string, mixed>> $rows
     */
    private function clientForList(array $rows, array &$history): WeclappClient
    {
        return $this->makeClient(
            [new Response(200, [], (string) json_encode(['result' => $rows]))],
            $history,
        );
    }

    #[DataProvider('resources')]
    public function test_each_resource_reads_its_own_endpoint_and_returns_its_own_dto(
        string $accessor,
        string $endpoint,
        string $dtoClass,
    ): void {
        $history = [];
        $client  = $this->clientFor(['id' => '1', 'version' => '1'], $history);

        $dto = $client->$accessor()->find('1');

        self::assertInstanceOf($dtoClass, $dto);
        self::assertSame('1', $dto->id);
        self::assertStringContainsString(
            '/' . $endpoint . '/id/1',
            (string) $history[0]['request']->getUri()->getPath(),
        );
    }

    public function test_ledger_account_maps_its_number_name_and_place_in_the_chart(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700020', 'version' => '2', 'accountNumber' => '4970', 'automatic' => false,
            'balanceSheetItem' => 'NEUTRALE_ERTRAEGE_ACCOUNTS', 'description' => 'Versicherungsentschaedigungen',
            'parentAccountId' => '700024', 'type' => 'IMPERSONAL_ACCOUNT',
        ], $history);

        $account = $client->ledgerAccounts()->find('700020');

        self::assertSame('4970', $account->accountNumber);
        self::assertSame('Versicherungsentschaedigungen', $account->description);
        self::assertSame('IMPERSONAL_ACCOUNT', $account->type);
        self::assertSame('NEUTRALE_ERTRAEGE_ACCOUNTS', $account->balanceSheetItem);
        self::assertSame('700024', $account->parentAccountId);
        self::assertFalse($account->automatic);
    }

    public function test_ledger_account_is_looked_up_by_its_account_number(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700020', 'accountNumber' => '4970']], $history);

        $account = $client->ledgerAccounts()->findByAccountNumber('4970');

        self::assertNotNull($account);
        self::assertSame('700020', $account->id);
        self::assertStringContainsString(
            'accountNumber-eq=4970',
            urldecode((string) $history[0]['request']->getUri()->getQuery()),
        );
    }

    public function test_ledger_account_lookup_returns_null_when_the_number_is_unknown(): void
    {
        $history = [];
        $client  = $this->clientForList([], $history);

        self::assertNull($client->ledgerAccounts()->findByAccountNumber('9999'));
    }

    public function test_financial_year_hydrates_its_periods(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700059', 'version' => '1', 'name' => '2026',
            'periods' => [[
                'id' => '700060', 'version' => '1', 'financialYearId' => '700059', 'name' => '1/2026',
                'open' => true, 'periodNumber' => 1, 'validFrom' => 1767222000000, 'validTo' => 1769814000000,
            ]],
        ], $history);

        $year = $client->financialYears()->find('700059');

        self::assertSame('2026', $year->name);
        self::assertNull($year->status, 'the reference tenant sends no status on a freshly created year');
        self::assertCount(1, $year->periods);
        self::assertInstanceOf(PeriodDTO::class, $year->periods[0]);
        self::assertSame('1/2026', $year->periods[0]->name);
        self::assertSame(1, $year->periods[0]->periodNumber);
        self::assertTrue($year->periods[0]->open);
    }

    public function test_financial_year_current_sends_the_status_filter(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700059', 'name' => '2026', 'status' => 'CURRENT']], $history);

        $year = $client->financialYears()->findCurrent();

        self::assertNotNull($year);
        self::assertSame('CURRENT', $year->status);
        self::assertStringContainsString(
            'status-eq=CURRENT',
            urldecode((string) $history[0]['request']->getUri()->getQuery()),
        );
    }

    public function test_bank_transaction_maps_a_disbursement(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700040', 'version' => '3', 'amount' => '-100', 'amountCostsOfMonetaryTraffic' => '0',
            'bankAccountId' => '700039', 'cleared' => false, 'createdById' => '700006', 'currencyId' => '801',
            'description' => 'Dauerauftrag', 'effectiveDate' => 1700691200000, 'paymentMethodId' => '700019',
            'paymentType' => 'DISBURSEMENT',
        ], $history);

        $transaction = $client->bankTransactions()->find('700040');

        self::assertSame('-100', $transaction->amount);
        self::assertSame('DISBURSEMENT', $transaction->paymentType);
        self::assertSame('700039', $transaction->bankAccountId);
        self::assertFalse($transaction->cleared);
        self::assertNull($transaction->origin, 'absent on the records read in the reference tenant');
        self::assertNull($transaction->partyId, 'only set once weclapp has matched the movement');
    }

    public function test_bank_transactions_are_listed_per_account_newest_first(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700040', 'bankAccountId' => '700039']], $history);

        $transactions = $client->bankTransactions()->findByBankAccountId('700039');

        self::assertCount(1, $transactions);
        $query = urldecode((string) $history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('bankAccountId-eq=700039', $query);
        self::assertStringContainsString('sort=-effectiveDate', $query);
    }

    public function test_bank_account_primary_sends_the_primary_filter(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700039', 'primary' => true]], $history);

        $account = $client->bankAccounts()->findPrimary();

        self::assertNotNull($account);
        self::assertTrue($account->primary);
        self::assertStringContainsString(
            'primary-eq=true',
            urldecode((string) $history[0]['request']->getUri()->getQuery()),
        );
    }

    public function test_sales_open_item_maps_its_amounts(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700038', 'version' => '1', 'amount' => '10', 'amountDiscount' => '0',
            'amountOpen' => '10', 'amountPaid' => '0', 'clearanceDate' => 1700604800000, 'cleared' => true,
            'openItemNumber' => '700001', 'openItemType' => 'DEBTOR', 'paymentApplications' => [],
            'salesInvoiceId' => '700037',
        ], $history);

        $item = $client->salesOpenItems()->find('700038');

        self::assertSame('700001', $item->openItemNumber);
        self::assertSame('DEBTOR', $item->openItemType);
        self::assertSame('10', $item->amount);
        self::assertSame('0', $item->amountPaid);
        self::assertTrue($item->cleared);
        self::assertSame('700037', $item->salesInvoiceId);
        self::assertSame([], $item->paymentApplications);
    }

    public function test_sales_open_item_hydrates_its_payment_applications(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700068', 'amountPaid' => '119',
            'paymentApplications' => [[
                'id' => '700069', 'version' => '1', 'amountApplied' => '59.5',
                'amountAppliedOriginCurrency' => '59.5', 'amountCostsOfMonetaryTraffic' => '0',
                'amountDiscountApplied' => '0', 'createdById' => '700006', 'openItemClearingId' => '700070',
            ]],
        ], $history);

        $item = $client->salesOpenItems()->find('700068');

        self::assertCount(1, $item->paymentApplications);
        $application = $item->paymentApplications[0];
        self::assertInstanceOf(PaymentApplicationDTO::class, $application);
        self::assertSame('59.5', $application->amountApplied);
        self::assertSame('700070', $application->openItemClearingId);
        self::assertNull($application->bankTransactionId, 'absent when the payment was not matched to one');
    }

    public function test_sales_open_items_open_sends_the_cleared_filter(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '1', 'cleared' => false]], $history);

        $items = $client->salesOpenItems()->findOpen();

        self::assertCount(1, $items);
        self::assertStringContainsString(
            'cleared-eq=false',
            urldecode((string) $history[0]['request']->getUri()->getQuery()),
        );
    }

    public function test_accounting_transaction_hydrates_its_posting_lines(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700071', 'version' => '0', 'currencyId' => '801', 'draft' => true,
            'externalRecordNumber' => 'RE700027', 'internalRecordNumber' => 'Beispiel GmbH',
            'reverseTransaction' => false, 'status' => 'DRAFT', 'transactionDate' => 1702764800000,
            'transactionNumber' => '700042', 'type' => 'OUTGOING_INVOICE',
            'transactionDetails' => [
                ['accountId' => '700023', 'amount' => '100', 'debitCredit' => 'CREDIT', 'taxId' => '700007'],
                ['accountId' => '700021', 'amount' => '119', 'debitCredit' => 'DEBIT'],
            ],
        ], $history);

        $transaction = $client->accountingTransactions()->find('700071');

        self::assertSame('700042', $transaction->transactionNumber);
        self::assertSame('OUTGOING_INVOICE', $transaction->type);
        self::assertSame('DRAFT', $transaction->status);
        self::assertTrue($transaction->draft);
        self::assertFalse($transaction->reverseTransaction);
        self::assertCount(2, $transaction->transactionDetails);
        self::assertInstanceOf(AccountingTransactionDetailDTO::class, $transaction->transactionDetails[0]);
        self::assertSame('CREDIT', $transaction->transactionDetails[0]->debitCredit);
        self::assertSame('700007', $transaction->transactionDetails[0]->taxId);
        self::assertNull($transaction->transactionDetails[1]->taxId, 'the contra line carries no tax');
        self::assertNull($transaction->conversionRate, 'absent while the transaction is in the tenant currency');
    }

    public function test_accounting_transaction_is_looked_up_by_its_number(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700071', 'transactionNumber' => '700042']], $history);

        $transaction = $client->accountingTransactions()->findByTransactionNumber('700042');

        self::assertNotNull($transaction);
        self::assertSame('700071', $transaction->id);
        self::assertStringContainsString(
            'transactionNumber-eq=700042',
            urldecode((string) $history[0]['request']->getUri()->getQuery()),
        );
    }

    public function test_cash_account_keeps_its_sheet_references_raw(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700017', 'version' => '1', 'accountId' => '700022', 'active' => true,
            'cashAccountSheets' => [['id' => '700043'], ['id' => '700044']], 'currencyId' => '801',
            'description' => 'Standardkasse', 'openingBalance' => '0', 'treasurerId' => '700006',
        ], $history);

        $account = $client->cashAccounts()->find('700017');

        self::assertSame('Standardkasse', $account->description);
        self::assertTrue($account->active);
        self::assertSame('700006', $account->treasurerId);
        self::assertSame([['id' => '700043'], ['id' => '700044']], $account->cashAccountSheets);
        self::assertNull($account->dcoCashLedger, 'absent in the reference tenant');
    }

    public function test_cash_account_sheet_hydrates_its_cash_count(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700052', 'version' => '0', 'cashAccountId' => '700017', 'closed' => false,
            'closingBalance' => '0', 'openingBalance' => '250', 'openingDate' => 1701382400000,
            'sheetNumber' => 7,
            'cashCountItems' => [
                ['quantity' => 12, 'value' => '0.01'],
                ['quantity' => 3, 'value' => '20'],
            ],
        ], $history);

        $sheet = $client->cashAccountSheets()->find('700052');

        self::assertSame(7, $sheet->sheetNumber);
        self::assertFalse($sheet->closed);
        self::assertSame('250', $sheet->openingBalance);
        self::assertCount(2, $sheet->cashCountItems);
        self::assertInstanceOf(CashAccountCashCountItemDTO::class, $sheet->cashCountItems[0]);
        self::assertSame(12, $sheet->cashCountItems[0]->quantity);
        self::assertSame('0.01', $sheet->cashCountItems[0]->value);
        self::assertNull($sheet->closingExplanation, 'only set once the sheet is closed with a note');
    }

    public function test_cash_account_sheet_reads_an_empty_cash_count_as_an_empty_list(): void
    {
        $history = [];
        $client  = $this->clientFor(
            ['id' => '700052', 'cashAccountId' => '700017', 'cashCountItems' => []],
            $history,
        );

        self::assertSame([], $client->cashAccountSheets()->find('700052')->cashCountItems);
    }

    public function test_cash_account_sheets_are_listed_per_register(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700052', 'cashAccountId' => '700017']], $history);

        $sheets = $client->cashAccountSheets()->findByCashAccountId('700017');

        self::assertCount(1, $sheets);
        $query = urldecode((string) $history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('cashAccountId-eq=700017', $query);
        self::assertStringContainsString('sort=-sheetNumber', $query);
    }

    public function test_cash_account_transaction_maps_a_withdrawal(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700051', 'version' => '1', 'accountId' => '700022', 'amount' => '-50',
            'cashAccountSheetId' => '700050', 'cleared' => false, 'createdById' => '700041',
            'currencyId' => '801', 'description' => 'Barentnahme', 'effectiveDate' => 1701296000000,
            'externalRecordNumber' => '700025', 'paymentMethodId' => '700018', 'paymentType' => 'DISBURSEMENT',
        ], $history);

        $transaction = $client->cashAccountTransactions()->find('700051');

        self::assertSame('-50', $transaction->amount);
        self::assertSame('700050', $transaction->cashAccountSheetId);
        self::assertSame('DISBURSEMENT', $transaction->paymentType);
        self::assertSame('700025', $transaction->externalRecordNumber);
        self::assertFalse($transaction->cleared);
        self::assertNull($transaction->taxId, 'absent on the records read in the reference tenant');
    }

    public function test_cash_account_transactions_are_listed_per_sheet(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '700051', 'cashAccountSheetId' => '700050']], $history);

        $transactions = $client->cashAccountTransactions()->findByCashAccountSheetId('700050');

        self::assertCount(1, $transactions);
        $query = urldecode((string) $history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('cashAccountSheetId-eq=700050', $query);
        self::assertStringContainsString('sort=-effectiveDate', $query);
    }
}
