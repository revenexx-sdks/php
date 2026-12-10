<?php

namespace Revenexx\Services;

use Revenexx\Client;
use Revenexx\InputFile;
use Mockery;
use PHPUnit\Framework\TestCase;
use Revenexx\Enums\RepSignInDecision;
use Revenexx\Enums\RepMfaFactor;

final class SalesRepsSignInTest extends TestCase
{
    private $client;
    private $salesRepsSignIn;

    protected function setUp(): void
    {
        $this->client = Mockery::mock(Client::class);
        $this->salesRepsSignIn = new SalesRepsSignIn($this->client);
    }

    public function testMethodSalesRepsAuthApprovalsRead(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthApprovalsRead(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthApprovalsAnswer(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthApprovalsAnswer(
            "",
            RepSignInDecision::APPROVE()
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthEnrol(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthEnrol(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthInvitationAccept(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthInvitationAccept(
            "",
            "usr_7c19f4a2e0"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthLogin(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthLogin(
            "jana.berger@example.com",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthLogout(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthLogout(
            "ses_5f2a91c3d7",
            "usr_7c19f4a2e0"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMagicLinkRequest(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMagicLinkRequest(
            "jana.berger@example.com"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMagicLinkConfirm(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMagicLinkConfirm(
            "",
            "usr_7c19f4a2e0"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMe(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMe(
            "ses_5f2a91c3d7",
            "usr_7c19f4a2e0"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaApprovalRequest(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaApprovalRequest(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaApprovalConfirm(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaApprovalConfirm(
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaAuthenticatorDelete(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaAuthenticatorDelete(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaAuthenticatorCreate(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaAuthenticatorCreate(
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaAuthenticatorConfirm(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaAuthenticatorConfirm(
            "492 018"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaChallengeRequest(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaChallengeRequest(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthMfaChallengeConfirm(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthMfaChallengeConfirm(
            "chl_19e0c4b7aa",
            "",
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthOtpRequest(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthOtpRequest(
            "jana.berger@example.com"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthOtpConfirm(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthOtpConfirm(
            "",
            "jana.berger@example.com"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthRecoveryRequest(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthRecoveryRequest(
            "jana.berger@example.com"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsAuthRecoveryConfirm(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsAuthRecoveryConfirm(
            "",
            "",
            "usr_7c19f4a2e0"
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRepsIdentity(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsRepsIdentity(
            ""
        );

        $this->assertSame($data, $response);
    }

    public function testMethodSalesRepsRepsInvite(): void
    {

        $data = array();

        $this->client
            ->allows()->call(Mockery::any(), Mockery::any(), Mockery::any(), Mockery::any())
            ->andReturn($data);

        $response = $this->salesRepsSignIn->salesRepsRepsInvite(
            ""
        );

        $this->assertSame($data, $response);
    }

}
